<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $orders = Order::query()->sales()->between($filters['from'] ?? null, $filters['to'] ?? null);

        return view('admin.reports.index', [
            'orders' => (clone $orders)->with('user')->latest()->paginate(20)->withQueryString(),
            'salesTotal' => (clone $orders)->sum('total'),
            'orderCount' => (clone $orders)->count(),
            'filters' => $filters,
        ]);
    }

    public function print(Request $request): View
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $orders = Order::query()
            ->sales()
            ->between($filters['from'] ?? null, $filters['to'] ?? null)
            ->with('user')
            ->latest()
            ->get();

        return view('admin.reports.print', [
            'orders' => $orders,
            'salesTotal' => $orders->sum('total'),
            'filters' => $filters,
        ]);
    }
}
