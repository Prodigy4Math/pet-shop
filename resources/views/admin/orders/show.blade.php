@extends('layouts.app')
@section('title', 'Kelola '.$order->order_number)
@section('content')

<div class="breadcrumbs">
    <a href="{{ route('admin.orders.index') }}">Pesanan</a>
    <span>/</span>
    <span>{{ $order->order_number }}</span>
</div>

<section class="page-heading">
    <span class="eyebrow">Pesanan {{ $order->order_number }}</span>
    <h1>Detail pesanan</h1>
    <p>
        <strong style="color:var(--ink)">{{ $order->user->name }}</strong>
        <span class="muted">({{ $order->user->email }})</span>
        &middot; {{ $order->created_at->format('d F Y, H:i') }} WIB
    </p>
</section>

<div class="checkout-layout">
    {{-- LEFT: Products & Shipping --}}
    <section class="form-card">
        <h2>🛍️ Rincian produk</h2>
        <div class="table-wrap" style="margin-bottom:28px">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td><strong style="color:var(--ink)">{{ $item->product_name }}</strong></td>
                            <td>Rp {{ number_format((float) $item->price, 0, ',', '.') }}</td>
                            <td><span class="status">× {{ $item->quantity }}</span></td>
                            <td style="color:var(--sage-light);font-weight:700">
                                Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <h2>📍 Informasi pengiriman</h2>
        <div class="detail-info-grid" style="margin-top:14px">
            <div class="info-row">
                <span class="info-row-icon">👤</span>
                <div class="info-row-content">
                    <p class="info-label">{{ $order->recipient_name }}</p>
                    <p class="info-value">{{ $order->recipient_phone }}</p>
                </div>
            </div>
            @if($order->shipping_distance_km !== null)
                <div class="info-row">
                    <span class="info-row-icon">📏</span>
                    <div class="info-row-content">
                        <p class="info-label">Jarak pengiriman</p>
                        <p class="info-value">{{ number_format((float) $order->shipping_distance_km, 2, ',', '.') }} km garis lurus dari pet shop</p>
                    </div>
                </div>
            @endif
            <div class="info-row">
                <span class="info-row-icon">📍</span>
                <div class="info-row-content">
                    <p class="info-label">{{ $order->shipping_address }}</p>
                    <p class="info-value">{{ $order->city }}{{ $order->postal_code ? ', '.$order->postal_code : '' }}</p>
                </div>
            </div>
            <div class="info-row">
                <span class="info-row-icon">💳</span>
                <div class="info-row-content">
                    <p class="info-label">
                        {{ match($order->payment_method) { 'midtrans' => 'Midtrans', 'cod' => 'Bayar di tempat (COD)', 'midtrans_qris' => 'QRIS Midtrans', 'qris' => 'QRIS Manual', default => 'Transfer Bank' } }}
                    </p>
                    @if($order->payment_proof)
                        <a class="text-link"
                           href="{{ Storage::disk('public')->url($order->payment_proof) }}"
                           target="_blank" rel="noopener"
                           style="font-size:13px">
                            🔍 Lihat bukti pembayaran
                        </a>
                    @else
                        <p class="info-value">Belum ada bukti pembayaran</p>
                    @endif
                </div>
            </div>
            @if($order->notes)
                <div class="info-row">
                    <span class="info-row-icon">📝</span>
                    <div class="info-row-content">
                        <p class="info-label">Catatan Pelanggan</p>
                        <p class="info-value">{{ $order->notes }}</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- Proof image preview (admin) --}}
        @if($order->payment_proof)
            <div style="margin-top:20px">
                <h2>📎 Bukti Pembayaran</h2>
                <img class="admin-proof-img"
                     src="{{ Storage::disk('public')->url($order->payment_proof) }}"
                     alt="Bukti pembayaran {{ $order->order_number }}">
            </div>
        @endif
    </section>

    {{-- RIGHT: Summary & Status --}}
    <aside class="summary-card">
        <h2>⚙️ Perbarui status</h2>
        <p style="margin:0 0 16px">
            Status saat ini:
            <span class="status status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
        </p>

        <form class="stack-form" method="POST" action="{{ route('admin.orders.status', $order) }}">
            @csrf @method('PATCH')
            <label>
                Status baru
                <select name="status" required>
                    @foreach($availableStatuses as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </label>
            <button class="button button-block" type="submit">💾 Simpan Status</button>
        </form>

        <hr>

        <div class="summary-line">
            <span>Subtotal produk</span>
            <strong>Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}</strong>
        </div>
        <div class="summary-line">
            <span>Ongkos kirim</span>
            <strong>Rp {{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</strong>
        </div>
        <div class="summary-line total-line">
            <span>Total pesanan</span>
            <strong style="color:var(--sage-light)">
                Rp {{ number_format((float) $order->total, 0, ',', '.') }}
            </strong>
        </div>

        <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--line)">
            <a class="text-link" href="{{ route('admin.orders.index') }}">&larr; Kembali ke daftar</a>
        </div>
    </aside>
</div>

@endsection
