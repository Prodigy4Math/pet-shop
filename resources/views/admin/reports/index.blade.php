@extends('layouts.app')
@section('title', 'Laporan Penjualan')
@section('content')

<section class="page-heading">
    <span class="eyebrow">Analisis Toko</span>
    <h1>Laporan penjualan</h1>
    <p>Pesanan yang sudah dibayar atau sedang diproses dalam rentang tanggal tertentu.</p>
</section>

<nav class="admin-nav" aria-label="Navigasi admin">
    <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
    <a href="{{ route('admin.categories.index') }}">🗂️ Kategori</a>
    <a href="{{ route('admin.products.index') }}">📦 Produk</a>
    <a href="{{ route('admin.orders.index') }}">🛒 Pesanan</a>
    <a class="active" href="{{ route('admin.reports.index') }}">📈 Laporan</a>
    <a href="{{ route('admin.profile.edit') }}">👤 Profil</a>
</nav>

{{-- FILTER --}}
<form class="filter-bar" method="GET">
    <label>Dari tanggal
        <input type="date" name="from" value="{{ $filters['from'] ?? '' }}">
    </label>
    <label>Sampai tanggal
        <input type="date" name="to" value="{{ $filters['to'] ?? '' }}">
    </label>
    <div style="display:flex;gap:10px;align-self:flex-end">
        <button class="button" type="submit">Tampilkan</button>
        <a class="button button-light" href="{{ route('admin.reports.print', request()->query()) }}" target="_blank" rel="noopener">🖨️ Cetak</a>
    </div>
</form>

{{-- SUMMARY STATS --}}
<div class="stats-grid stats-grid-small" style="margin-bottom:28px">
    <article class="stat-card">
        <span>Jumlah Transaksi</span>
        <strong>{{ number_format($orderCount) }}</strong>
        <div class="stat-icon">📋</div>
    </article>
    <article class="stat-card">
        <span>Total Penjualan</span>
        <strong>Rp {{ number_format((float) $salesTotal, 0, ',', '.') }}</strong>
        <div class="stat-icon">💰</div>
    </article>
</div>

{{-- DATA TABLE --}}
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nomor Pesanan</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td><strong style="color:var(--ink)">{{ $order->order_number }}</strong></td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                    <td><span class="status status-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                    <td style="color:var(--sage-light);font-weight:700">Rp {{ number_format((float) $order->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty-cell">Tidak ada transaksi untuk rentang tanggal ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="pagination-wrap">{{ $orders->links() }}</div>

@endsection
