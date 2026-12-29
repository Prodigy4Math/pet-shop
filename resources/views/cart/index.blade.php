@extends('layouts.app')
@section('title', 'Keranjang')
@section('content')
    <section class="page-heading">
        <span class="eyebrow">BELANJA ANDA</span>
        <h1>Keranjang belanja</h1>
    </section>

    @if($items->isEmpty())
        <div class="empty-panel">
            <span class="empty-icon">🛒</span>
            <h2>Keranjang masih kosong</h2>
            <p>Temukan kebutuhan untuk kucing kesayangan Anda.</p>
            <a class="button" href="{{ route('shop.index') }}">Mulai belanja &rarr;</a>
        </div>
    @else
        <div class="cart-layout">
            {{-- TABLE --}}
            <div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                                <tr>
                                    <td>
                                        <div class="cart-product">
                                            <img src="{{ $item->product?->image_url ?? asset('images/no-image.svg') }}"
                                                 alt="{{ $item->product?->name ?? '' }}">
                                            <div class="cart-product-info">
                                                <span class="cart-product-name">
                                                    {{ $item->product?->name ?? 'Produk tidak tersedia' }}
                                                </span>
                                                @if($item->product?->category)
                                                    <span class="cart-product-cat">{{ $item->product->category->name }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <strong style="color:var(--sage-light)">
                                            Rp {{ number_format((float) ($item->product?->price ?? 0), 0, ',', '.') }}
                                        </strong>
                                    </td>
                                    <td>
                                        <form class="quantity-form" method="POST" action="{{ route('cart.update', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="quantity" min="1"
                                                   max="{{ $item->product?->stock ?? 99 }}"
                                                   value="{{ $item->quantity }}" aria-label="Jumlah">
                                            <button class="button button-small" type="submit">Ubah</button>
                                        </form>
                                    </td>
                                    <td>
                                        <strong style="color:var(--ink)">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </strong>
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('cart.destroy', $item) }}"
                                              onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-button text-danger" type="submit">🗑️ Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="margin-top:16px;">
                    <a class="text-link" href="{{ route('shop.index') }}">&larr; Lanjut belanja</a>
                </div>
            </div>

            {{-- SUMMARY --}}
            <aside class="summary-card">
                <h2>Ringkasan</h2>

                @php $cartSubtotal = $items->sum(fn ($item) => $item->subtotal); @endphp

                <div class="summary-line">
                    <span>Subtotal ({{ $items->count() }} produk)</span>
                    <strong>Rp {{ number_format($cartSubtotal, 0, ',', '.') }}</strong>
                </div>
                <div class="summary-line">
                    <span>Ongkos kirim</span>
                    <strong style="color:var(--ink-muted);font-style:italic">Dihitung saat checkout</strong>
                </div>
                <p class="muted" style="font-size:12px;margin:4px 0">Rp1.000 untuk setiap rentang jarak 10 km.</p>
                <div class="summary-line total-line">
                    <span>Estimasi total</span>
                    <strong>Rp {{ number_format($cartSubtotal, 0, ',', '.') }}</strong>
                </div>

                <a class="button button-block" href="{{ route('checkout.index') }}"
                   style="margin-top:20px">
                    Lanjut ke Checkout &rarr;
                </a>

                <div style="margin-top:16px;display:flex;flex-direction:column;gap:8px;">
                    <span style="font-size:11px;color:var(--ink-muted);display:flex;align-items:center;gap:6px;">
                        🔒 Transaksi aman & terenkripsi
                    </span>
                    <span style="font-size:11px;color:var(--ink-muted);display:flex;align-items:center;gap:6px;">
                        🚚 Ongkir dihitung berdasarkan jarak alamat tujuan
                    </span>
                </div>
            </aside>
        </div>
    @endif
@endsection
