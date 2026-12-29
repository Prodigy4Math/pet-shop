<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('shop.home', [
            'categories' => Category::catRelated()->withCount('products')->orderBy('name')->get(),
            'products' => Product::query()->active()->catRelated()->with('category')->latest()->take(8)->get(),
            'bestSellers' => Product::query()->active()->catRelated()->with('category')
                ->whereHas('orderItems.order', fn ($orders) => $orders->whereIn('status', [
                    Order::STATUS_PAID,
                    Order::STATUS_PROCESSING,
                    Order::STATUS_SHIPPED,
                    Order::STATUS_COMPLETED,
                ]))
                ->withSum(['orderItems as sold_quantity' => fn ($items) => $items->whereHas(
                    'order',
                    fn ($orders) => $orders->whereIn('status', [
                        Order::STATUS_PAID,
                        Order::STATUS_PROCESSING,
                        Order::STATUS_SHIPPED,
                        Order::STATUS_COMPLETED,
                    ])
                )], 'quantity')
                ->orderByDesc('sold_quantity')->latest()->take(4)->get(),
        ]);
    }
}
