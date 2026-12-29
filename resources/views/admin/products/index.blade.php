@extends('layouts.app')
@section('title', 'Kelola Produk')
@section('content')

<section class="page-heading">
    <span class="eyebrow">Pengelolaan Toko</span>
    <h1>Produk</h1>
    <p>Kelola semua produk yang tersedia di toko Anda.</p>
</section>

<nav class="admin-nav" aria-label="Navigasi admin">
    <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
    <a href="{{ route('admin.categories.index') }}">🗂️ Kategori</a>
    <a class="active" href="{{ route('admin.products.index') }}">📦 Produk</a>
    <a href="{{ route('admin.orders.index') }}">🛒 Pesanan</a>
    <a href="{{ route('admin.reports.index') }}">📈 Laporan</a>
    <a href="{{ route('admin.profile.edit') }}">👤 Profil</a>
</nav>

<div class="section-heading">
    <div>
        <span class="eyebrow">Daftar</span>
        <h2>Semua produk</h2>
    </div>
    <a class="button" href="{{ route('admin.products.create') }}">+ Tambah Produk</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>
                        <div class="cart-product">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                            <div class="cart-product-info">
                                <span class="cart-product-name">{{ $product->name }}</span>
                                @if($product->weight_gram)
                                    <span class="cart-product-cat">⚖️ {{ number_format($product->weight_gram) }} gram</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="meta-tag">{{ $product->category->name }}</span>
                    </td>
                    <td style="color:var(--sage-light);font-weight:700">
                        Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                    </td>
                    <td>
                        <span class="status {{ $product->stock > 10 ? 'status-completed' : ($product->stock > 0 ? 'status-pending' : 'status-cancelled') }}">
                            {{ $product->stock > 0 ? $product->stock.' stok' : 'Habis' }}
                        </span>
                    </td>
                    <td>
                        <span class="status {{ $product->is_active ? 'status-completed' : 'status-cancelled' }}">
                            {{ $product->is_active ? '✅ Aktif' : '⛔ Nonaktif' }}
                        </span>
                    </td>
                    <td class="action-cell">
                        <a class="button button-small button-light"
                           href="{{ route('admin.products.edit', $product) }}">✏️ Ubah</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                              onsubmit="return confirm('Arsipkan produk ini? Produk tidak akan terlihat di toko.')">
                            @csrf @method('DELETE')
                            <button class="button button-small button-danger" type="submit">🗑️ Arsipkan</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-cell">
                        Produk belum tersedia.
                        <a class="text-link" href="{{ route('admin.products.create') }}">Tambah sekarang</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="pagination-wrap">{{ $products->links() }}</div>

@endsection
