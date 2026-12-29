<article class="product-card">
    <a class="product-image" href="{{ route('shop.show', $product) }}">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        @if($product->stock === 0)
            <div class="product-image-overlay">Stok Habis</div>
        @endif
        @if(($product->sold_quantity ?? 0) > 0)
            <span class="product-badge">Terlaris</span>
        @endif
    </a>
    <div class="product-info">
        <span class="eyebrow">{{ $product->category->name }}</span>
        <h3><a href="{{ route('shop.show', $product) }}">{{ $product->name }}</a></h3>
        <p class="price">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
        @if(($product->reviews_count ?? 0) > 0)
            <p class="stock-note">⭐ {{ number_format((float) $product->reviews_avg_rating, 1, ',', '.') }} · {{ $product->reviews_count }} ulasan</p>
        @endif
        <p class="stock-note">
            @if($product->stock > 10)
                ✅ Stok {{ $product->stock }}
            @elseif($product->stock > 0)
                ⚠️ Sisa {{ $product->stock }}
            @else
                ❌ Stok habis
            @endif
        </p>
        @auth
            @if($product->stock > 0)
                <form method="POST" action="{{ route('cart.store') }}" class="card-add-form">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button class="button button-block" type="submit">+ Tambah ke Keranjang</button>
                </form>
            @else
                <button class="button button-block button-light" disabled style="cursor:not-allowed;opacity:.55">Stok Habis</button>
            @endif
        @else
            <a class="button button-block button-light" href="{{ route('login') }}">Masuk untuk membeli</a>
        @endauth
    </div>
</article>
