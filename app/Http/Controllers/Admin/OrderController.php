<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate(['status' => ['nullable', 'in:'.implode(',', Order::STATUSES)]]);

        return view('admin.orders.index', [
            'orders' => Order::with('user')
                ->status($data['status'] ?? null)
                ->latest()
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load(['user', 'items']),
            'availableStatuses' => array_merge([$order->status], $this->transitions()[$order->status] ?? []),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:'.implode(',', Order::STATUSES)]]);

        DB::transaction(function () use ($order, $data): void {
            $lockedOrder = Order::with('items')->lockForUpdate()->findOrFail($order->id);
            $oldStatus = $lockedOrder->status;
            $newStatus = $data['status'];

            $allowedTransitions = $this->transitions();

            if ($oldStatus !== $newStatus && ! in_array($newStatus, $allowedTransitions[$oldStatus] ?? [], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status dari '.ucfirst($oldStatus).' ke '.ucfirst($newStatus).' tidak diizinkan.',
                ]);
            }

            if ($newStatus === Order::STATUS_CANCELLED && $oldStatus !== Order::STATUS_CANCELLED) {
                foreach ($lockedOrder->items as $item) {
                    $item->product()->withTrashed()->first()?->increment('stock', $item->quantity);
                }
            }

            $lockedOrder->update([
                'status' => $newStatus,
                'paid_at' => $newStatus === Order::STATUS_PAID
                    ? ($lockedOrder->paid_at ?? now())
                    : $lockedOrder->paid_at,
            ]);
        }, 3);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    private function transitions(): array
    {
        return [
            Order::STATUS_PENDING => [Order::STATUS_PAID, Order::STATUS_PROCESSING, Order::STATUS_CANCELLED],
            Order::STATUS_PAID => [Order::STATUS_PROCESSING, Order::STATUS_CANCELLED],
            Order::STATUS_PROCESSING => [Order::STATUS_SHIPPED, Order::STATUS_CANCELLED],
            Order::STATUS_SHIPPED => [Order::STATUS_COMPLETED],
            Order::STATUS_COMPLETED => [],
            Order::STATUS_CANCELLED => [],
        ];
    }
}
