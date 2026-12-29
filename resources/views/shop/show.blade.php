@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="breadcrumbs">
        <a href="{{ route('shop.index') }}">Produk</a>
        <span>/</span>
        <a href="{{ route('shop.category', $product->category) }}">{{ $product->category->name }}</a>
        <span>/</span>
        <span>{{ $product->name }}</span>
    </div>

    <section class="detail-grid">
        <div class="detail-image">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
        </div>

        <div class="detail-copy">
            <span class="eyebrow">{{ $product->category->name }}</span>
            <h1>{{ $product->name }}</h1>
            <p class="detail-price">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
            <p class="muted">
                @if($product->reviews_count > 0)
                    ⭐ {{ number_format((float) $product->reviews_avg_rating, 1, ',', '.') }} dari 5 · {{ $product->reviews_count }} ulasan
                @else
                    Belum ada ulasan
                @endif
            </p>

            <div class="product-meta-tags">
                @if($product->stock > 0)
                    <span class="meta-tag" style="color:var(--sage-light);border-color:rgba(74,124,89,.3)">
                        ✅ Tersedia · {{ $product->stock }} stok
                    </span>
                @else
                    <span class="meta-tag" style="color:var(--red);border-color:rgba(229,92,92,.3)">
                        ❌ Stok Habis
                    </span>
                @endif
                @if($product->weight_gram)
                    <span class="meta-tag">⚖️ {{ number_format($product->weight_gram) }} gram</span>
                @endif
                <span class="meta-tag">🏷️ {{ $product->category->name }}</span>
            </div>

            @if($product->description)
                <div class="description">{!! nl2br(e($product->description)) !!}</div>
            @endif

            @auth
                @if($product->stock > 0)
                    <form method="POST" action="{{ route('cart.store') }}" class="buy-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <label>
                            Jumlah
                            <input type="number" name="quantity"
                                   min="1" max="{{ min(99, $product->stock) }}"
                                   value="1" required>
                        </label>
                        <button class="button" type="submit">🛒 Tambah ke Keranjang</button>
                    </form>
                @else
                    <div style="margin-top:28px">
                        <button class="button button-light" disabled style="cursor:not-allowed;opacity:.6">Stok Habis</button>
                        <p class="muted" style="margin-top:10px">Produk ini sedang tidak tersedia. Cek lagi nanti.</p>
                    </div>
                @endif
            @else
                <div style="margin-top:28px">
                    <a class="button" href="{{ route('login') }}">Masuk untuk membeli</a>
                    <p class="muted" style="margin-top:10px">
                        Belum punya akun? <a class="text-link" href="{{ route('register') }}">Daftar gratis</a>
                    </p>
                </div>
            @endauth

            {{-- Keunggulan produk --}}
            <div style="display:flex;gap:20px;flex-wrap:wrap;margin-top:28px;padding-top:20px;border-top:1px solid var(--line);">
                <span style="font-size:12px;color:var(--ink-muted);font-weight:600;display:flex;align-items:center;gap:6px;">🚚 Pengiriman Cepat</span>
                <span style="font-size:12px;color:var(--ink-muted);font-weight:600;display:flex;align-items:center;gap:6px;">🔒 Pembayaran Aman</span>
                <span style="font-size:12px;color:var(--ink-muted);font-weight:600;display:flex;align-items:center;gap:6px;">✅ Produk Original</span>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Pengalaman Pelanggan</span>
                <h2>Ulasan produk</h2>
            </div>
        </div>
        @auth
            @if($canReview)
                <form class="form-card stack-form" method="POST" action="{{ route('products.reviews.store', $product) }}" style="margin-bottom:20px">
                    @csrf
                    <label>
                        Rating
                        <select name="rating" required>
                            @for($rating = 5; $rating >= 1; $rating--)
                                <option value="{{ $rating }}" @selected((int) old('rating', $existingReview?->rating ?? 5) === $rating)>
                                    {{ str_repeat('⭐', $rating) }} ({{ $rating }}/5)
                                </option>
                            @endfor
                        </select>
                    </label>
                    <label>
                        Ceritakan pengalaman Anda <span class="muted">(opsional)</span>
                        <textarea name="comment" rows="3" maxlength="1000">{{ old('comment', $existingReview?->comment) }}</textarea>
                    </label>
                    <button class="button" type="submit">{{ $existingReview ? 'Perbarui ulasan' : 'Kirim ulasan' }}</button>
                </form>
            @endif
        @endauth
        @forelse($reviews as $review)
            <article class="form-card" style="margin-bottom:12px">
                <strong>{{ $review->user->name }}</strong>
                <span style="color:#e5a84b;margin-left:8px">{{ str_repeat('⭐', $review->rating) }}</span>
                <small class="muted" style="display:block">{{ $review->created_at->format('d M Y') }}</small>
                @if($review->comment)
                    <p style="margin:10px 0 0">{{ $review->comment }}</p>
                @endif
            </article>
        @empty
            <div class="empty-panel"><p>Belum ada ulasan. Jadilah pelanggan pertama yang memberikan ulasan.</p></div>
        @endforelse
    </section>

    @if($relatedProducts->isNotEmpty())
        <section class="section">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">PILIHAN LAIN</span>
                    <h2>Produk serupa</h2>
                </div>
                <a class="text-link" href="{{ route('shop.category', $product->category) }}">
                    Lihat semua {{ $product->category->name }} &rarr;
                </a>
            </div>
            <div class="product-grid">
                @foreach($relatedProducts as $related)
                    @include('shop.partials.product-card', ['product' => $related])
                @endforeach
            </div>
        </section>
    @endif
@endsection
