@extends('layouts.app')
@section('title', 'Kelola Kategori')
@section('content')

<section class="page-heading">
    <span class="eyebrow">Pengelolaan Toko</span>
    <h1>Kategori produk</h1>
    <p>Kelola kategori untuk mengorganisir produk di toko Anda.</p>
</section>

<nav class="admin-nav" aria-label="Navigasi admin">
    <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
    <a class="active" href="{{ route('admin.categories.index') }}">🗂️ Kategori</a>
    <a href="{{ route('admin.products.index') }}">📦 Produk</a>
    <a href="{{ route('admin.orders.index') }}">🛒 Pesanan</a>
    <a href="{{ route('admin.reports.index') }}">📈 Laporan</a>
    <a href="{{ route('admin.profile.edit') }}">👤 Profil</a>
</nav>

<div class="section-heading">
    <div>
        <span class="eyebrow">Daftar</span>
        <h2>Semua kategori</h2>
    </div>
    <a class="button" href="{{ route('admin.categories.create') }}">+ Tambah Kategori</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nama Kategori</th>
                <th>Slug</th>
                <th>Jumlah Produk</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>
                        <strong style="color:var(--ink)">{{ $category->name }}</strong>
                        @if($category->description)
                            <br><small class="muted">{{ Str::limit($category->description, 80) }}</small>
                        @endif
                    </td>
                    <td><code style="background:var(--bg-glass-2);padding:3px 8px;border-radius:5px;font-size:12px;color:var(--sage-light)">{{ $category->slug }}</code></td>
                    <td>
                        <span class="status" style="background:rgba(74,124,89,.15);color:var(--mint)">{{ $category->products_count }} produk</span>
                    </td>
                    <td class="action-cell">
                        <a class="button button-small button-light" href="{{ route('admin.categories.edit', $category) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button class="button button-small button-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty-cell">Kategori belum tersedia. <a class="text-link" href="{{ route('admin.categories.create') }}">Tambah sekarang</a></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="pagination-wrap">{{ $categories->links() }}</div>

@endsection
