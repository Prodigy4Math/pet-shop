<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MidtransService
{
    public function createSnapTransaction(Order $order): string
    {
        if (blank(config('midtrans.server_key'))) {
            throw new RuntimeException('Midtrans belum dikonfigurasi. Isi MIDTRANS_SERVER_KEY pada file .env.');
        }

        if ($order->midtrans_redirect_url) {
            return $order->midtrans_redirect_url;
        }

        $items = $order->items->map(fn ($item) => [
            'id' => (string) ($item->product_id ?? $item->id),
            'price' => (int) round((float) $item->price),
            'quantity' => (int) $item->quantity,
            'name' => mb_substr($item->product_name, 0, 50),
        ]);
        if ((int) round((float) $order->shipping_cost) > 0) {
            $items->push([
                'id' => 'shipping',
                'price' => (int) round((float) $order->shipping_cost),
                'quantity' => 1,
                'name' => 'Ongkos kirim',
            ]);
        }

        try {
            $response = Http::withBasicAuth(config('midtrans.server_key'), '')
                ->acceptJson()
                ->asJson()
                ->withOptions(['verify' => config('midtrans.ca_bundle')])
                ->timeout(20)
                ->post(config('midtrans.snap_url'), [
                'transaction_details' => [
                    'order_id' => $order->order_number,
                    'gross_amount' => (int) round((float) $order->total),
                ],
                'callbacks' => [
                    'finish' => route('orders.show', $order).'?midtrans_return=1',
                ],
                'credit_card' => ['secure' => true],
                // Tanpa filter: Snap menawarkan semua kanal aktif pada dashboard merchant.
                'customer_details' => [
                    'first_name' => $order->recipient_name,
                    'phone' => $order->recipient_phone,
                    'email' => $order->user?->email,
                    'shipping_address' => [
                        'first_name' => $order->recipient_name,
                        'phone' => $order->recipient_phone,
                        'address' => $order->shipping_address,
                        'city' => $order->city,
                        'postal_code' => $order->postal_code,
                        'country_code' => 'IDN',
                    ],
                ],
                'item_details' => $items->values()->all(),
            ]);
        } catch (\Throwable $exception) {
            report($exception);
            throw new RuntimeException('Layanan Midtrans tidak dapat dihubungi. Coba buat ulang tautan pembayaran.');
        }

        if (! $response->successful() || ! $response->json('token') || ! $response->json('redirect_url')) {
            report(new RuntimeException('Midtrans Snap transaction gagal dibuat: HTTP '.$response->status()));
            throw new RuntimeException('Tautan pembayaran Midtrans gagal dibuat. Periksa konfigurasi lalu coba lagi.');
        }

        $order->forceFill([
            'midtrans_snap_token' => $response->json('token'),
            'midtrans_redirect_url' => $response->json('redirect_url'),
        ])->save();

        return $order->midtrans_redirect_url;
    }

    public function validSignature(array $payload): bool
    {
        $key = config('midtrans.server_key');
        if (blank($key) || ! isset($payload['order_id'], $payload['status_code'], $payload['gross_amount'], $payload['signature_key'])) {
            return false;
        }

        $expected = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].$key);

        return hash_equals($expected, (string) $payload['signature_key']);
    }

    public function syncPaymentStatus(Order $order): void
    {
        if (blank(config('midtrans.server_key')) || $order->status !== Order::STATUS_PENDING) {
            return;
        }

        $response = Http::withBasicAuth(config('midtrans.server_key'), '')
            ->acceptJson()
            ->withOptions(['verify' => config('midtrans.ca_bundle')])
            ->timeout(15)
            ->get(rtrim(config('midtrans.api_url'), '/').'/v2/'.rawurlencode($order->order_number).'/status');

        if (! $response->successful()
            || (int) $response->json('gross_amount') !== (int) round((float) $order->total)) {
            return;
        }

        $status = $response->json('transaction_status');
        $isPaid = ($response->json('status_code') === '200' && $status === 'settlement')
            || ($response->json('status_code') === '200'
                && $status === 'capture'
                && $response->json('fraud_status') === 'accept');

        $updates = ['midtrans_transaction_id' => $response->json('transaction_id') ?? $order->midtrans_transaction_id];
        if ($isPaid) {
            $updates['status'] = Order::STATUS_PAID;
            $updates['paid_at'] = now();
        }
        $order->forceFill($updates)->save();
    }
}
