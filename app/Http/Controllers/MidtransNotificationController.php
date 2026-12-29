<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MidtransNotificationController extends Controller
{
    public function __invoke(Request $request, MidtransService $midtrans): JsonResponse
    {
        $payload = $request->all();
        abort_unless($midtrans->validSignature($payload), 403, 'Invalid Midtrans signature.');

        $order = Order::where('order_number', $payload['order_id'])->firstOrFail();
        abort_unless(in_array($order->payment_method, ['midtrans', 'midtrans_qris'], true), 400, 'Order does not use Midtrans.');
        abort_unless((int) $payload['gross_amount'] === (int) round((float) $order->total), 400, 'Amount mismatch.');

        DB::transaction(function () use ($order, $payload): void {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $status = $payload['transaction_status'] ?? '';
            $isPaid = ($payload['status_code'] ?? '') === '200'
                && ($status === 'settlement'
                    || ($status === 'capture' && ($payload['fraud_status'] ?? '') === 'accept'));

            $updates = ['midtrans_transaction_id' => $payload['transaction_id'] ?? $lockedOrder->midtrans_transaction_id];
            if ($isPaid && ! in_array($lockedOrder->status, [Order::STATUS_CANCELLED, Order::STATUS_PAID, Order::STATUS_PROCESSING, Order::STATUS_SHIPPED, Order::STATUS_COMPLETED], true)) {
                $updates['status'] = Order::STATUS_PAID;
                $updates['paid_at'] = now();
            }
            $lockedOrder->forceFill($updates)->save();
        });

        return response()->json(['received' => true]);
    }
}
