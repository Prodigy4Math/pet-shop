<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'productCount' => Product::catRelated()->count(),
            'customerCount' => User::where('role', User::ROLE_USER)->count(),
            'orderCount' => Order::count(),
            'salesTotal' => Order::sales()->sum('total'),
            'recentOrders' => Order::with('user')->latest()->take(8)->get(),
        ]);
    }
}
