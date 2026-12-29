@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    {{-- ── HERO ── --}}
    <section class="hero">
        <div class="hero-copy">
            <span class="eyebrow eyebrow-light">✦ Semua Kebutuhan Kucing</span>
            <h1>Rawat si manis<br>dengan sepenuh hati.</h1>
            <p>Temukan makanan, mainan, aksesoris, dan perlengkapan perawatan kucing terbaik di MIONG Pet Shop.</p>
            <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
                <a class="button" href="{{ route('shop.index') }}" style="font-size:14.5px;padding:13px 28px;">
                    Jelajahi Produk &rarr;
                </a>
                @guest
                    <a class="button button-outline" href="{{ route('register') }}" style="padding:13px 24px;">
                        Daftar Gratis
                    </a>
                @endguest
            </div>
            <div class="hero-badges">
                <span class="hero-badge"><span>✅</span> 100% Original</span>
                <span class="hero-badge"><span>🚚</span> Pengiriman Cepat</span>
                <span class="hero-badge"><span>🔒</span> Pembayaran Aman</span>
            </div>
        </div>
        <div class="hero-art" aria-hidden="true">
            <span class="paw paw-one">🐾</span>
            <span class="paw paw-two">🐈</span>
            <span class="paw paw-three">🐾</span>
        </div>
    </section>

    {{-- ── FEATURE STRIP ── --}}
    <div class="feature-strip">
        <div class="feature-item">
            <span class="feature-item-icon">🚚</span>
            <div class="feature-item-text">
                <strong>Ongkir Terjangkau</strong>
                <small>Rp1.000 untuk jarak sampai 10 km</small>
            </div>
        </div>
        <div class="feature-item">
            <span class="feature-item-icon">🛡️</span>
            <div class="feature-item-text">
                <strong>Produk 100% Original</strong>
                <small>Bergaransi resmi dari produsen</small>
            </div>
        </div>
        <div class="feature-item">
            <span class="feature-item-icon">💳</span>
            <div class="feature-item-text">
                <strong>Bayar Mudah</strong>
                <small>Transfer bank &amp; bayar di tempat (COD)</small>
            </div>
        </div>
        <div class="feature-item">
            <span class="feature-item-icon">🐾</span>
            <div class="feature-item-text">
                <strong>Khusus Kucing</strong>
                <small>Produk terkurasi untuk si manis</small>
            </div>
        </div>
    </div>

    {{-- ── KATEGORI ── --}}
    <section class="section">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Pilih Sesuai Kebutuhan</span>
                <h2>Kategori kebutuhan kucing</h2>
            </div>
            <a class="text-link" href="{{ route('shop.index') }}">Lihat semua &rarr;</a>
        </div>
        <div class="category-grid">
            @forelse($categories as $category)
                @php
                    $name = strtolower($category->name);
                    $icon = '🐾';
                    if (str_contains($name, 'makan') || str_contains($name, 'food')) $icon = '🍖';
                    elseif (str_contains($name, 'kucing') || str_contains($name, 'cat')) $icon = '🐈';
                    elseif (str_contains($name, 'anjing') || str_contains($name, 'dog')) $icon = '🐕';
                    elseif (str_contains($name, 'ikan') || str_contains($name, 'fish')) $icon = '🐟';
                    elseif (str_contains($name, 'burung') || str_contains($name, 'bird')) $icon = '🐦';
                    elseif (str_contains($name, 'snack') || str_contains($name, 'camilan')) $icon = '🦴';
                    elseif (str_contains($name, 'vitamin') || str_contains($name, 'suplemen') || str_contains($name, 'kesehatan')) $icon = '💊';
                    elseif (str_contains($name, 'kandang') || str_contains($name, 'cage') || str_contains($name, 'rumah')) $icon = '🏠';
                    elseif (str_contains($name, 'mainan') || str_contains($name, 'toy')) $icon = '🎾';
                    elseif (str_contains($name, 'mandi') || str_contains($name, 'grooming') || str_contains($name, 'perawatan')) $icon = '🛁';
                    elseif (str_contains($name, 'aksesoris') || str_contains($name, 'aksesori')) $icon = '🎀';
                    elseif (str_contains($name, 'pasir') || str_contains($name, 'litter')) $icon = '🪣';
                    elseif (str_contains($name, 'kelinci') || str_contains($name, 'rabbit')) $icon = '🐰';
                    elseif (str_contains($name, 'hamster')) $icon = '🐹';
                @endphp
                <a class="category-card" href="{{ route('shop.category', $category) }}">
                    <span class="category-icon">{{ $icon }}</span>
                    <strong>{{ $category->name }}</strong>
                    <small>{{ $category->products_count }} produk</small>
                </a>
            @empty
                <p class="empty-state">Kategori segera hadir.</p>
            @endforelse
        </div>
    </section>

    {{-- ── PRODUK TERBARU ── --}}
    <section class="section">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Pilihan Terbaik</span>
                <h2>Produk terbaru</h2>
            </div>
            <a class="text-link" href="{{ route('shop.index') }}">Belanja sekarang &rarr;</a>
        </div>
        <div class="product-grid">
            @forelse($products as $product)
                @include('shop.partials.product-card', ['product' => $product])
            @empty
                <p class="empty-state" style="grid-column:1/-1">Produk sedang disiapkan. Silakan kembali lagi nanti.</p>
            @endforelse
        </div>
    </section>

    {{-- ── PRODUK TERLARIS ── --}}
    @if($bestSellers->isNotEmpty())
    <section class="section">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Paling Banyak Dibeli</span>
                <h2>Produk terlaris</h2>
            </div>
            <a class="text-link" href="{{ route('shop.index') }}">Lihat semua &rarr;</a>
        </div>
        <div class="product-grid">
            @foreach($bestSellers as $product)
                @include('shop.partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>
    @endif

    {{-- ── TRUST / WHY MIONG ── --}}
    <section class="trust-section">
        <span class="eyebrow" style="justify-content:center">✦ Mengapa MIONG?</span>
        <h2 style="margin-top:14px">Dipercaya ribuan pelanggan</h2>
        <p>Kami berkomitmen menyediakan produk pilihan terbaik untuk kucing kesayangan Anda.</p>
        <div class="trust-grid">
            <div class="trust-item">
                <span class="trust-icon">🌿</span>
                <strong>Produk Berkualitas</strong>
                <p>Semua produk telah melalui seleksi ketat dan bersertifikat aman untuk hewan peliharaan Anda.</p>
            </div>
            <div class="trust-item">
                <span class="trust-icon">⚡</span>
                <strong>Pengiriman Lokal</strong>
                <p>Ongkir dihitung berdasarkan jarak dari MIONG CAT GALLERY, hingga jangkauan 100 km.</p>
            </div>
            <div class="trust-item">
                <span class="trust-icon">💚</span>
                <strong>Harga Terbaik</strong>
                <p>Harga kompetitif langsung dari distributor resmi, tanpa perantara yang membebani biaya ekstra.</p>
            </div>
        </div>
    </section>

    {{-- ── CTA ── --}}
    @guest
    <section class="section" style="text-align:center;padding:60px 0 24px">
        <span class="eyebrow" style="justify-content:center">✦ Bergabung Sekarang</span>
        <h2 style="margin-top:16px;font-size:clamp(24px,3.5vw,38px);line-height:1.15">Belanja lebih mudah<br>dengan akun MIONG</h2>
        <p style="color:var(--ink-muted);margin:14px auto 32px;max-width:460px;font-size:15px;line-height:1.7">
            Daftar gratis dan nikmati kemudahan melacak pesanan, menyimpan alamat, dan promo eksklusif.
        </p>
        <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
            <a class="button" href="{{ route('register') }}" style="padding:14px 30px;font-size:14.5px;">Daftar Gratis &rarr;</a>
            <a class="button button-outline" href="{{ route('login') }}" style="padding:14px 26px;font-size:14.5px;">Masuk ke Akun</a>
        </div>
    </section>
    @endguest
@endsection
