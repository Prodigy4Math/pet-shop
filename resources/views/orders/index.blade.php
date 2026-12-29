@extends('layouts.app')
@section('title', 'Pesanan Saya')
@section('content')

    <section class="page-heading">
        <span class="eyebrow">Riwayat Belanja</span>
        <h1>Pesanan saya</h1>
        <p>Semua riwayat pesanan yang pernah Anda buat.</p>
    </section>

    @if($orders->isEmpty())
        <div class="empty-panel">
            <span class="empty-icon">📦</span>
            <h2>Belum ada pesanan</h2>
            <p>Yuk pilih kebutuhan untuk kucing kesayangan Anda!</p>
            <a class="button" href="{{ route('shop.index') }}">Mulai belanja &rarr;</a>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nomor Pesanan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>
                                <strong style="color:var(--ink)">{{ $order->order_number }}</strong>
                            </td>
                            <td style="color:var(--ink-muted)">
                                {{ $order->created_at->format('d/m/Y') }}<br>
                                <small>{{ $order->created_at->format('H:i') }} WIB</small>
                            </td>
                            <td>
                                <strong style="color:var(--sage-light)">
                                    Rp {{ number_format((float) $order->total, 0, ',', '.') }}
                                </strong>
                            </td>
                            <td>
                                <span class="meta-tag" style="font-size:11px">
                                    {{ match($order->payment_method) { 'midtrans' => 'Midtrans', 'cod' => '🚚 COD', 'midtrans_qris' => 'QRIS Midtrans', 'qris' => 'QRIS Manual', default => '🏦 Transfer' } }}
                                </span>
                            </td>
                            <td>
                                <span class="status status-{{ $order->status }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>
                                <a class="button button-small" href="{{ route('orders.show', $order) }}">
                                    Detail &rarr;
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $orders->links() }}</div>
    @endif

@endsection
