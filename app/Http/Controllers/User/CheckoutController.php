<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\ShippingCalculator;
use App\Services\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(Request $request, ShippingCalculator $shipping): View|RedirectResponse
    {
        $items = $request->user()->carts()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda masih kosong.');
        }
        if ($items->contains(fn ($item) => ! $item->product
            || $item->product->trashed()
            || ! $item->product->is_active
            || ! $item->product->isCatRelated()
            || $item->quantity > $item->product->stock)) {
            return redirect()->route('cart.index')->with('error', 'Ada produk yang tidak tersedia atau stoknya berubah. Perbarui keranjang sebelum checkout.');
        }

        return view('checkout.index', [
            'items' => $items,
            'subtotal' => $items->sum(fn ($item) => $item->subtotal),
            'origin' => $shipping->origin(),
            'shippingConfig' => config('shipping'),
            'defaultPaymentMethod' => filled(config('midtrans.server_key')) && filled(config('midtrans.client_key'))
                ? 'midtrans'
                : 'transfer',
        ]);
    }

    public function quote(Request $request, ShippingCalculator $shipping): \Illuminate\Http\JsonResponse
    {
        $data = $request->validate([
            'destination_latitude' => ['required', 'numeric', 'between:-90,90'],
            'destination_longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        return response()->json($shipping->quote((float) $data['destination_latitude'], (float) $data['destination_longitude']));
    }

    public function store(Request $request, ShippingCalculator $shipping): RedirectResponse
    {
        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'max:20'],
            'shipping_address' => ['required', 'string', 'max:2000'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'destination_latitude' => ['required', 'numeric', 'between:-90,90'],
            'destination_longitude' => ['required', 'numeric', 'between:-180,180'],
            'payment_method' => ['required', 'in:midtrans,transfer,cod'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($data['payment_method'] === 'midtrans'
            && (blank(config('midtrans.server_key')) || blank(config('midtrans.client_key')))) {
            return redirect()->route('checkout.index')
                ->withInput()
                ->with('error', 'Pembayaran Midtrans belum dikonfigurasi. Keranjang dan stok Anda tidak berubah. Pilih transfer bank atau COD; atau minta admin melengkapi kredensial Midtrans.');
        }

        $quote = $shipping->quote((float) $data['destination_latitude'], (float) $data['destination_longitude']);
        $shippingCents = $quote['shipping_cost'] * 100;
        $order = DB::transaction(function () use ($request, $data, $quote, $shippingCents): Order {
            $cartItems = $request->user()->carts()->with('product')->lockForUpdate()->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Keranjang Anda masih kosong.']);
            }

            $lockedItems = [];
            $subtotalCents = 0;
            foreach ($cartItems as $item) {
                $product = $item->product()->lockForUpdate()->first();
                if (! $product || $product->trashed() || ! $product->is_active
                    || ! $product->isCatRelated() || $item->quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok atau ketersediaan produk berubah. Periksa kembali keranjang Anda.',
                    ]);
                }
                $unitPriceCents = (int) round((float) $product->price * 100);
                $subtotalCents += $unitPriceCents * $item->quantity;
                $lockedItems[] = [$item, $product, $unitPriceCents];
            }

            $order = $request->user()->orders()->create([
                ...$data,
                'subtotal' => $subtotalCents / 100,
                'shipping_cost' => $shippingCents / 100,
                'total' => ($subtotalCents + $shippingCents) / 100,
                'destination_latitude' => $data['destination_latitude'],
                'destination_longitude' => $data['destination_longitude'],
                'shipping_distance_km' => $quote['distance_km'],
            ]);

            foreach ($lockedItems as [$item, $product, $unitPriceCents]) {
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $item->quantity,
                    'subtotal' => ($unitPriceCents * $item->quantity) / 100,
                ]);

                $product->decrement('stock', $item->quantity);
            }

            $request->user()->carts()->delete();

            return $order;
        }, 3);

        if ($data['payment_method'] !== 'midtrans') {
            $message = match ($data['payment_method']) {
                'transfer' => 'Pesanan dibuat. Hubungi owner untuk rekening resmi, lalu unggah bukti transfer pada halaman pesanan.',
                'cod' => 'Pesanan dibuat dengan metode bayar di tempat. Siapkan pembayaran saat pesanan tiba.',
            };

            return redirect()->route('orders.show', $order)->with('success', $message);
        }

        try {
            return redirect()->away(app(MidtransService::class)->createSnapTransaction($order->load('items', 'user')));
        } catch (\RuntimeException $exception) {
            return redirect()->route('orders.show', $order)->with('error', $exception->getMessage());
        }
    }
}
