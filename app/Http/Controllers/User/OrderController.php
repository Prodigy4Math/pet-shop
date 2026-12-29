<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('orders.index', [
            'orders' => $request->user()->orders()->latest()->paginate(10),
        ]);
    }

    public function show(Request $request, Order $order, MidtransService $midtrans): View
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        if (in_array($order->payment_method, ['midtrans', 'midtrans_qris'], true)
            && $order->status === Order::STATUS_PENDING) {
            try {
                $midtrans->syncPaymentStatus($order);
                $order->refresh();
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        return view('orders.show', ['order' => $order->load('items')]);
    }

    public function uploadProof(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        abort_unless($order->status === Order::STATUS_PENDING, 403);
        abort_unless($order->payment_method === 'transfer', 403);

        $data = $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $path = $data['payment_proof']->store('payment-proofs', 'public');
        if (! $path) {
            return back()->withErrors(['payment_proof' => 'Bukti pembayaran gagal disimpan. Silakan coba lagi.']);
        }

        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }
        $order->update(['payment_proof' => $path]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah dan menunggu verifikasi admin.');
    }

    public function payWithMidtrans(Request $request, Order $order, MidtransService $midtrans): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        abort_unless(in_array($order->payment_method, ['midtrans', 'midtrans_qris'], true) && $order->status === Order::STATUS_PENDING, 404);

        try {
            return redirect()->away($midtrans->createSnapTransaction($order->load('items', 'user')));
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    public function buyAgain(Request $request, Order $order): RedirectResponse
        {
            abort_unless($order->user_id === $request->user()->id, 404);

            $added = 0;
            $unavailable = 0;
            foreach ($order->items()->with('product')->get() as $item) {
                $product = $item->product;
                if (! $product || ! $product->is_active || ! $product->isCatRelated() || $product->stock < 1) {
                    $unavailable++;
                    continue;
                }

                $cart = Cart::firstOrNew([
                    'user_id' => $request->user()->id,
                    'product_id' => $product->id,
                ]);
                $cart->quantity = min($product->stock, (int) $cart->quantity + $item->quantity);
                $cart->save();
                $added++;
            }

            if ($added === 0) {
                return back()->with('error', 'Produk dari pesanan ini sudah tidak tersedia.');
            }

            $message = $added.' produk berhasil dimasukkan ke keranjang.';
            if ($unavailable > 0) {
                $message .= ' '.$unavailable.' produk dilewati karena stok atau produknya tidak tersedia.';
            }

            return redirect()->route('cart.index')->with('success', $message);
    }
}
