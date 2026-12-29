@extends('layouts.app')
@section('title', 'Pesanan '.$order->order_number)
@section('content')

    <div class="breadcrumbs">
        <a href="{{ route('orders.index') }}">Pesanan saya</a>
        <span>/</span>
        <span>{{ $order->order_number }}</span>
    </div>

    <section class="page-heading">
        <span class="eyebrow">DETAIL PESANAN</span>
        <h1>{{ $order->order_number }}</h1>
        <p>
            Dibuat {{ $order->created_at->format('d F Y, H:i') }} WIB
            &middot; <span class="status status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
        </p>
    </section>

    {{-- ORDER STATUS TIMELINE --}}
    @php
        $statuses = ['pending', 'paid', 'processing', 'shipped', 'completed'];
        $currentIndex = array_search($order->status, $statuses);
        if ($order->status === 'cancelled') $currentIndex = -1;
    @endphp

    @if($order->status !== 'cancelled')
        <div class="order-timeline">
            @foreach($statuses as $i => $step)
                @php
                    $done    = $currentIndex !== false && $i < $currentIndex;
                    $current = $currentIndex !== false && $i === $currentIndex;
                    $icons   = ['⏳','💳','⚙️','📦','✅'];
                    $labels  = ['Menunggu','Dibayar','Diproses','Dikirim','Selesai'];
                @endphp
                <div class="timeline-step {{ $done ? 'done' : ($current ? 'current' : '') }}">
                    <div class="timeline-dot">{{ $icons[$i] }}</div>
                    <span class="timeline-label">{{ $labels[$i] }}</span>
                </div>
            @endforeach
        </div>
    @else
        <div style="display:flex;align-items:center;gap:10px;padding:14px 18px;background:rgba(229,92,92,.1);border:1px solid rgba(229,92,92,.3);border-radius:var(--r-md);margin-bottom:24px;">
            <span style="font-size:20px">❌</span>
            <div>
                <strong style="color:var(--red)">Pesanan Dibatalkan</strong>
                <p style="font-size:13px;color:var(--ink-muted);margin:2px 0 0">Pesanan ini telah dibatalkan.</p>
            </div>
        </div>
    @endif

    <div class="checkout-layout">
        {{-- LEFT: Products & Address --}}
        <section class="form-card">
            <h2>🛍️ Produk dipesan</h2>
            <div class="table-wrap" style="margin-bottom:28px">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td><strong style="color:var(--ink)">{{ $item->product_name }}</strong></td>
                                <td>Rp {{ number_format((float) $item->price, 0, ',', '.') }}</td>
                                <td><span class="status">× {{ $item->quantity }}</span></td>
                                <td style="color:var(--sage-light);font-weight:700">
                                    Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <h2>📍 Alamat pengiriman</h2>
            <div class="detail-info-grid" style="margin-top:12px">
                <div class="info-row">
                    <span class="info-row-icon">👤</span>
                    <div class="info-row-content">
                        <p class="info-label">{{ $order->recipient_name }}</p>
                        <p class="info-value">{{ $order->recipient_phone }}</p>
                    </div>
                </div>
                <div class="info-row">
                    <span class="info-row-icon">📍</span>
                    <div class="info-row-content">
                        <p class="info-label">{{ $order->shipping_address }}</p>
                        <p class="info-value">{{ $order->city }}{{ $order->postal_code ? ', '.$order->postal_code : '' }}</p>
                    </div>
                </div>
                @if($order->notes)
                    <div class="info-row">
                        <span class="info-row-icon">📝</span>
                        <div class="info-row-content">
                            <p class="info-label">Catatan</p>
                            <p class="info-value">{{ $order->notes }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        {{-- RIGHT: Payment --}}
        <aside class="summary-card">
            <h2>💳 Pembayaran</h2>
            <form method="POST" action="{{ route('orders.buy-again', $order) }}" style="margin-bottom:16px">
                @csrf
                <button class="button button-light button-block" type="submit">🔁 Beli Lagi</button>
            </form>

            <div class="summary-line">
                <span>Subtotal</span>
                <strong>Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}</strong>
            </div>
            <div class="summary-line">
                <span>Ongkos kirim</span>
                <strong>Rp {{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</strong>
            </div>
            @if($order->shipping_distance_km !== null)
                <div class="summary-line">
                    <span>Jarak pengiriman</span>
                    <strong>{{ number_format((float) $order->shipping_distance_km, 2, ',', '.') }} km</strong>
                </div>
            @endif
            <div class="summary-line total-line">
                <span>Total</span>
                <strong>Rp {{ number_format((float) $order->total, 0, ',', '.') }}</strong>
            </div>

            <div style="margin:16px 0;padding:14px;background:var(--bg-glass);border-radius:var(--r-md);border:1px solid var(--line)">
                <p style="font-size:12px;font-weight:700;color:var(--ink-muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px">
                    Metode Pembayaran
                </p>
                <p style="font-weight:700;color:var(--ink)">
                    {{ match($order->payment_method) { 'midtrans' => 'Midtrans (pilih kanal pembayaran)', 'cod' => '🚚 Bayar di Tempat (COD)', 'midtrans_qris' => 'QRIS Otomatis (Midtrans)', 'qris' => 'QRIS Manual', default => '🏦 Transfer Bank' } }}
                </p>
            </div>

            {{-- Upload bukti bayar (hanya jika transfer & pending) --}}
            @if($order->status === 'pending' && in_array($order->payment_method, ['midtrans', 'midtrans_qris'], true))
                <div class="payment-info-box" style="margin-top:16px">
                    <h4>Pembayaran Midtrans</h4>
                    <p class="muted">Nominal pembayaran: <strong>Rp {{ number_format((float) $order->total, 0, ',', '.') }}</strong>. Status lunas akan diperbarui otomatis setelah pembayaran terkonfirmasi.</p>
                    @if($order->midtrans_redirect_url)
                        <a class="button button-block" href="{{ $order->midtrans_redirect_url }}" target="_blank" rel="noopener">Lanjutkan Pembayaran</a>
                    @elseif(blank(config('midtrans.server_key')))
                        <p class="muted">Pembayaran belum dapat dibuat karena Server Key Midtrans belum dikonfigurasi. Hubungi admin toko.</p>
                    @else
                        <form method="POST" action="{{ route('orders.midtrans.pay', $order) }}">
                            @csrf
                            <button class="button button-block" type="submit">Buat Tautan Pembayaran</button>
                        </form>
                    @endif
                </div>
            @endif

            @if($order->status === 'pending' && $order->payment_method === 'cod')
                <div class="payment-info-box" style="margin-top:16px">
                    <h4>Bayar di Tempat (COD)</h4>
                    <p class="muted">Siapkan uang tunai sebesar <strong>Rp {{ number_format((float) $order->total, 0, ',', '.') }}</strong>. Pembayaran dilakukan kepada kurir saat pesanan diterima.</p>
                </div>
            @endif

            @if($order->status === 'pending' && $order->payment_method === 'transfer')
                @if($order->payment_proof)
                    <div style="margin-bottom:16px">
                        <p style="font-size:12px;font-weight:700;color:var(--ink-muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px">
                            Bukti Pembayaran
                        </p>
                        <img class="proof-preview"
                             src="{{ Storage::disk('public')->url($order->payment_proof) }}"
                             alt="Bukti pembayaran">
                        <a class="text-link"
                           href="{{ Storage::disk('public')->url($order->payment_proof) }}"
                           target="_blank" rel="noopener"
                           style="font-size:12px">
                            Buka di tab baru &rarr;
                        </a>
                    </div>
                @endif

                <div class="payment-info-box" style="margin-bottom:16px">
                    <h4>Informasi Transfer</h4>
                    <p class="muted">Hubungi owner untuk meminta nomor rekening resmi: <a href="{{ config('payment.whatsapp_url') }}" target="_blank" rel="noopener">{{ config('payment.whatsapp_phone') }}</a>.</p>
                </div>

                <form method="POST" action="{{ route('orders.proof', $order) }}"
                      enctype="multipart/form-data" class="stack-form">
                    @csrf
                    <label style="font-weight:700;color:var(--ink)">
                        Unggah Bukti Transfer
                        <input type="file" name="payment_proof"
                               accept="image/jpeg,image/png,image/webp" required>
                    </label>
                    <small class="muted">JPG, PNG, WebP · maksimal 4 MB</small>
                    <button class="button button-block" type="submit">Kirim Bukti Pembayaran</button>
                </form>
            @endif

            @if($order->status === 'completed')
                <div style="margin-top:16px;padding:14px;background:rgba(74,124,89,.1);border:1px solid rgba(74,124,89,.3);border-radius:var(--r-md);text-align:center">
                    <p style="font-size:22px;margin-bottom:4px">✅</p>
                    <p style="font-weight:700;color:var(--sage-light)">Pesanan Selesai</p>
                    <p style="font-size:12px;color:var(--ink-muted)">Terima kasih sudah berbelanja di MIONG!</p>
                </div>
            @endif
        </aside>
    </div>

    <div style="margin-top:16px;">
        <a class="text-link" href="{{ route('orders.index') }}">&larr; Kembali ke daftar pesanan</a>
    </div>

@endsection
