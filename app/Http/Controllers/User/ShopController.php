<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $products = Product::query()
            ->active()
            ->catRelated()
            ->with('category')
            ->withSum(['orderItems as sold_quantity' => fn ($items) => $items->whereHas(
                'order',
                fn ($orders) => $orders->whereIn('status', [
                    Order::STATUS_PAID,
                    Order::STATUS_PROCESSING,
                    Order::STATUS_SHIPPED,
                    Order::STATUS_COMPLETED,
                ])
            )], 'quantity')
            ->search($filters['q'] ?? null)
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category_id', $category))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('shop.index', [
            'products' => $products,
            'categories' => Category::catRelated()->orderBy('name')->get(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active && $product->isCatRelated(), 404);
        $canReview = auth()->check() && auth()->user()->orders()
            ->where('status', \App\Models\Order::STATUS_COMPLETED)
            ->whereHas('items', fn ($items) => $items->where('product_id', $product->id))
            ->exists();
        $existingReview = auth()->check()
            ? $product->reviews()->where('user_id', auth()->id())->first()
            : null;

        return view('shop.show', [
            'product' => $product->load('category')->loadCount('reviews')->loadAvg('reviews', 'rating'),
            'reviews' => $product->reviews()->with('user')->latest()->get(),
            'canReview' => $canReview,
            'existingReview' => $existingReview,
            'relatedProducts' => Product::query()
                ->active()
                ->catRelated()
                ->where('category_id', $product->category_id)
                ->whereKeyNot($product->getKey())
                ->take(4)
                ->get(),
        ]);
    }

    public function category(Category $category): View
    {
        abort_unless($category->isCatRelated(), 404);

        return view('shop.index', [
            'products' => Product::query()
                ->active()
                ->catRelated()
                ->where('category_id', $category->id)
                ->with('category')
                ->latest()
                ->paginate(12),
            'categories' => Category::catRelated()->orderBy('name')->get(),
            'selectedCategory' => $category,
        ]);
    }
}
