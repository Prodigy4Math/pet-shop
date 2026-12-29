<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $items = $request->user()->carts()->with('product.category')->get();

        return view('cart.index', compact('items'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::query()->active()->catRelated()->findOrFail($data['product_id']);
        $cart = $request->user()->carts()->firstOrNew(['product_id' => $product->id]);
        $quantity = (int) $cart->quantity + $data['quantity'];

        if ($quantity > $product->stock) {
            return back()->withErrors(['quantity' => 'Jumlah melebihi stok produk yang tersedia.']);
        }

        $cart->quantity = $quantity;
        $cart->save();

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === $request->user()->id, 404);

        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        $cart->load('product');

        if (! $cart->product || $cart->product->trashed() || ! $cart->product->is_active
            || ! $cart->product->isCatRelated() || $data['quantity'] > $cart->product->stock) {
            return back()->withErrors(['quantity' => 'Jumlah melebihi stok produk yang tersedia.']);
        }

        $cart->update(['quantity' => $data['quantity']]);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === $request->user()->id, 404);
        $cart->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
