@extends('layouts.app')
@section('title', 'Kelola Pesanan')
@section('content')

<section class="page-heading">
    <span class="eyebrow">Pengelolaan Toko</span>
    <h1>Pesanan pelanggan</h1>
    <p>Pantau dan kelola semua pesanan yang masuk.</p>
</section>

<nav class="admin-nav" aria-label="Navigasi admin">
    <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
    <a href="{{ route('admin.categories.index') }}">🗂️ Kategori</a>
    <a href="{{ route('admin.products.index') }}">📦 Produk</a>
    <a class="active" href="{{ route('admin.orders.index') }}">🛒 Pesanan</a>
    <a href="{{ route('admin.reports.index') }}">📈 Laporan</a>
    <a href="{{ route('admin.profile.edit') }}">👤 Profil</a>
</nav>

<form class="filter-bar compact-filter" method="GET">
    <label style="flex:1">
        Filter status
        <select name="status">
            <option value="">Semua status</option>
            @foreach(\App\Models\Order::STATUSES as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    </label>
    <button class="button" type="submit" style="align-self:flex-end">Filter</button>
    @if(request('status'))
        <a class="button button-light" href="{{ route('admin.orders.index') }}" style="align-self:flex-end">Reset</a>
    @endif
</form>

@if(request('status'))
    <p style="color:var(--ink-muted);font-size:13px;margin:-14px 0 18px;">
        Menampilkan pesanan dengan status:
        <span class="status status-{{ request('status') }}">{{ ucfirst(request('status')) }}</span>
    </p>
@endif

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nomor Pesanan</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th>Pembayaran</th>
                <th>Total</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>
                        <strong style="color:var(--ink)">{{ $order->order_number }}</strong>
                    </td>
                    <td>
                        {{ $order->user->name }}
                        <br><small class="muted">{{ $order->user->email }}</small>
                    </td>
                    <td style="color:var(--ink-muted)">
                        {{ $order->created_at->format('d/m/Y') }}<br>
                        <small>{{ $order->created_at->format('H:i') }}</small>
                    </td>
                    <td>
                        <span class="meta-tag" style="font-size:11px">
                            {{ match($order->payment_method) { 'midtrans' => 'Midtrans', 'cod' => '🚚 COD', 'midtrans_qris' => 'QRIS Midtrans', 'qris' => 'QRIS Manual', default => '🏦 Transfer' } }}
                        </span>
                        @if($order->payment_proof)
                            <br><span style="font-size:10px;color:var(--sage-light);font-weight:700">📎 Ada bukti</span>
                        @endif
                    </td>
                    <td style="color:var(--sage-light);font-weight:700">
                        Rp {{ number_format((float) $order->total, 0, ',', '.') }}
                    </td>
                    <td>
                        <span class="status status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                    </td>
                    <td>
                        <a class="button button-small" href="{{ route('admin.orders.show', $order) }}">
                            Kelola &rarr;
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty-cell">Pesanan tidak ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="pagination-wrap">{{ $orders->links() }}</div>

@endsection
