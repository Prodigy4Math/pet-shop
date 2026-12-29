<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $hasPurchased = $request->user()->orders()
            ->where('status', Order::STATUS_COMPLETED)
            ->whereHas('items', fn ($items) => $items->where('product_id', $product->id))
            ->exists();

        if (! $hasPurchased) {
            return back()->withErrors(['review' => 'Ulasan hanya dapat diberikan setelah produk selesai dibeli.']);
        }

        ProductReview::updateOrCreate(
            ['product_id' => $product->id, 'user_id' => $request->user()->id],
            $data
        );

        return back()->with('success', 'Ulasan produk berhasil disimpan.');
    }
}
