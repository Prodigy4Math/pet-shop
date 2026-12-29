@extends('layouts.app')

@section('title', isset($selectedCategory) ? $selectedCategory->name : 'Produk')

@section('content')
    @php
        $selectedFilterCategory = request()->query('category', ($selectedCategory ?? null)?->id);
    @endphp
    <section class="page-heading">
        <span class="eyebrow">TOKO MIONG</span>
        <h1>{{ isset($selectedCategory) ? $selectedCategory->name : 'Temukan kebutuhan mereka' }}</h1>
        <p>
            @if(isset($selectedCategory) && $selectedCategory->description)
                {{ $selectedCategory->description }}
            @else
                Pilih produk favorit untuk sahabat kesayangan Anda.
            @endif
        </p>
    </section>

    <form class="filter-bar" method="GET" action="{{ route('shop.index') }}">
        <label style="flex:1;min-width:200px;">
            <input type="search" name="q" value="{{ request('q') }}"
                   placeholder="🔍  Cari nama produk..." aria-label="Cari produk">
        </label>
        <label style="min-width:200px;">
            Kategori
            <select name="category" aria-label="Pilih kategori">
                <option value="">Semua kategori</option>
                @foreach($categories as $filterCategory)
                    <option value="{{ $filterCategory->id }}"
                        @selected((string) $selectedFilterCategory === (string) $filterCategory->id)>
                        {{ $filterCategory->name }}
                    </option>
                @endforeach
            </select>
        </label>
        <button class="button" type="submit" style="align-self:flex-end">Cari produk</button>
        @if(request('q') || request('category'))
            <a class="button button-light" href="{{ route('shop.index') }}" style="align-self:flex-end">Reset</a>
        @endif
    </form>

    @if(request('q') || request('category'))
        <p style="color:var(--ink-muted);font-size:13px;margin:-14px 0 18px;">
            Menampilkan {{ $products->total() }} produk
            @if(request('q')) untuk "<strong style="color:var(--ink)">{{ request('q') }}</strong>" @endif
            @if(isset($selectedCategory)) dalam kategori <strong style="color:var(--ink)">{{ $selectedCategory->name }}</strong> @endif
        </p>
    @endif

    <div class="product-grid">
        @forelse($products as $product)
            @include('shop.partials.product-card', ['product' => $product])
        @empty
            <div class="empty-panel" style="grid-column:1/-1">
                <span class="empty-icon">🔍</span>
                <h2>Produk tidak ditemukan</h2>
                <p>Coba kata kunci atau kategori lain.</p>
                <a class="button" href="{{ route('shop.index') }}">Lihat semua produk</a>
            </div>
        @endforelse
    </div>
    <div class="pagination-wrap">{{ $products->appends(request()->query())->links() }}</div>
@endsection
