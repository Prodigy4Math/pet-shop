 @extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')

{{-- DASHBOARD WELCOME --}}
<section class="admin-welcome">
    <div class="admin-welcome-copy">
        <span class="eyebrow">✦ Ruang Admin · {{ now()->translatedFormat('l, d F Y') }}</span>
        <h1>Halo, Admin MIONG! 🐱</h1>
        <p>Kelola toko, pantau pesanan, dan rawat setiap kebutuhan anabul dari satu tempat.</p>
    </div>
    <div class="admin-cat-mascot" aria-label="Maskot kucing MIONG">
        <img src="{{ asset('images/miong-cat-gallery-logo.svg') }}" alt="Maskot kucing MIONG">
    </div>
</section>

{{-- ADMIN NAV --}}
<nav class="admin-nav" aria-label="Navigasi admin">
    <a class="active" href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
    <a href="{{ route('admin.categories.index') }}">🗂️ Kategori</a>
    <a href="{{ route('admin.products.index') }}">📦 Produk</a>
    <a href="{{ route('admin.orders.index') }}">🛒 Pesanan</a>
    <a href="{{ route('admin.reports.index') }}">📈 Laporan</a>
    <a href="{{ route('admin.profile.edit') }}">👤 Profil</a>
</nav>

{{-- STATS GRID --}}
<div class="stats-grid">
    <article class="stat-card stat-card--green">
        <div class="stat-icon">📦</div>
        <span>Total Produk</span>
        <strong>{{ number_format($productCount) }}</strong>
        <span class="stat-trend up">▲ Aktif di katalog</span>
    </article>
    <article class="stat-card stat-card--blue">
        <div class="stat-icon">👥</div>
        <span>Pelanggan</span>
        <strong>{{ number_format($customerCount) }}</strong>
        <span class="stat-trend up">▲ Terdaftar</span>
    </article>
    <article class="stat-card stat-card--amber">
        <div class="stat-icon">🛒</div>
        <span>Total Pesanan</span>
        <strong>{{ number_format($orderCount) }}</strong>
        <span class="stat-trend up">▲ Semua waktu</span>
    </article>
    <article class="stat-card stat-card--purple">
        <div class="stat-icon">💰</div>
        <span>Total Penjualan</span>
        <strong style="font-size:clamp(16px,2vw,24px)">Rp {{ number_format((float) $salesTotal, 0, ',', '.') }}</strong>
        <span class="stat-trend up">▲ Sudah dibayar</span>
    </article>
</div>

{{-- RECENT ORDERS --}}
<section class="section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">Aktivitas Terbaru</span>
            <h2>Pesanan terbaru</h2>
        </div>
        <a class="text-link" href="{{ route('admin.orders.index') }}">Kelola semua &rarr;</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nomor</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                    <tr>
                        <td><strong style="color:var(--sage-light)">{{ $order->order_number }}</strong></td>
                        <td>
                            {{ $order->user->name }}<br>
                            <small class="muted">{{ $order->user->email }}</small>
                        </td>
                        <td style="color:var(--ink-muted)">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td style="color:var(--sage-light);font-weight:700;font-family:'Outfit',sans-serif">
                            Rp {{ number_format((float) $order->total, 0, ',', '.') }}
                        </td>
                        <td><span class="status status-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                        <td>
                            <a class="button button-small" href="{{ route('admin.orders.show', $order) }}">
                                Kelola &rarr;
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-cell">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

@endsection
