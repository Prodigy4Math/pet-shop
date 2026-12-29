@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
    <section class="page-heading">
        <span class="eyebrow">LANGKAH TERAKHIR</span>
        <h1>Checkout</h1>
        <p>Pastikan alamat dan ringkasan pesanan Anda sudah benar sebelum melanjutkan.</p>
    </section>

    <div class="checkout-layout">
        {{-- FORM --}}
        <form class="form-card stack-form" method="POST" action="{{ route('checkout.store') }}">
            @csrf

            <h2>📍 Informasi penerima</h2>
            <div class="form-row">
                <label>
                    Nama penerima
                    <input name="recipient_name"
                           value="{{ old('recipient_name', auth()->user()->name) }}"
                           required maxlength="255" placeholder="Nama lengkap penerima">
                </label>
                <label>
                    Nomor telepon
                    <input name="recipient_phone" type="tel"
                           value="{{ old('recipient_phone', auth()->user()->phone) }}"
                           required maxlength="20" placeholder="08xx-xxxx-xxxx">
                </label>
            </div>

            <label>
                Alamat lengkap
                <textarea name="shipping_address" rows="3" required maxlength="2000"
                          placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan...">{{ old('shipping_address', auth()->user()->address) }}</textarea>
            </label>

            <div>
                <strong>Titik lokasi pengiriman</strong>
                <p class="muted" style="margin:4px 0 10px">Titik MIONG ditandai di peta. Klik peta atau geser pin tujuan; nama jalan akan dicari otomatis dan ongkir dihitung dari titik toko.</p>
                <button class="button button-light" type="button" id="use-current-location" style="margin:0 0 10px">📍 Gunakan lokasi saya sekarang</button>
                <div id="shipping-map" style="height:320px;border-radius:12px;border:1px solid var(--line);z-index:0"></div>
                <input type="hidden" id="destination_latitude" name="destination_latitude" value="{{ old('destination_latitude') }}">
                <input type="hidden" id="destination_longitude" name="destination_longitude" value="{{ old('destination_longitude') }}">
                <p id="destination-coordinates" class="muted" style="font-size:12px;margin:6px 0 0" aria-live="polite">Koordinat tujuan belum dipilih.</p>
                <p id="shipping-quote-status" class="muted" aria-live="polite" style="margin:8px 0 0">
                    {{ $origin ? 'Pilih titik tujuan pada peta untuk menghitung ongkir.' : 'Lokasi pet shop belum diatur. Admin perlu mengisi koordinat toko di file .env.' }}
                </p>
            </div>

            <div class="form-row">
                <label>
                    Kota / Kabupaten
                    <input name="city" value="{{ old('city') }}" maxlength="100" placeholder="Contoh: Jakarta Selatan">
                </label>
                <label>
                    Kode pos
                    <input name="postal_code" value="{{ old('postal_code') }}" maxlength="10" placeholder="12345">
                </label>
            </div>

            <h2>💳 Metode pembayaran</h2>
            <label>
                Pilih metode
                <select name="payment_method" required id="payment_method_select">
                    <option value="midtrans" @selected(old('payment_method', $defaultPaymentMethod) === 'midtrans')>
                        Midtrans — QRIS otomatis, transfer bank, dan e-wallet yang aktif
                    </option>
                    <option value="transfer" @selected(old('payment_method') === 'transfer')>Transfer bank — konfirmasi manual</option>
                    <option value="cod" @selected(old('payment_method') === 'cod')>Bayar di tempat (COD)</option>
                </select>
            </label>

            {{-- Bank info (shown for transfer) --}}
            <div class="payment-info-box" id="bank_info_box" style="display:none">
                <h4>Informasi Rekening Transfer</h4>
                <p style="font-size:13px;color:var(--ink-muted);margin:4px 0 10px">Hubungi owner untuk meminta nomor rekening resmi, lalu unggah bukti pembayaran setelah pesanan dibuat.</p>
                <a href="{{ config('payment.whatsapp_url') }}" target="_blank" rel="noopener">Hubungi owner melalui WhatsApp</a>
            </div>

            <div class="payment-info-box" id="midtrans_info_box">
                <h4>Pembayaran melalui Midtrans</h4>
                <p style="font-size:13px;color:var(--ink-muted);margin:4px 0 0">Setelah pesanan dibuat, halaman Midtrans menampilkan kanal pembayaran yang aktif pada akun merchant, seperti QRIS, transfer bank, dan e-wallet.</p>
                @if(blank(config('midtrans.server_key')))
                    <p style="font-size:13px;color:#e9a1a1;margin:8px 0 0">Midtrans belum dikonfigurasi. Pesanan tidak akan dibuat sebelum admin mengatur MIDTRANS_SERVER_KEY.</p>
                @endif
            </div>

            <div class="payment-info-box" id="cod_info_box" style="display:none">
                <h4>🚚 Bayar di Tempat (COD)</h4>
                <p style="font-size:13px;color:var(--ink-muted);margin:4px 0 0">
                    Siapkan uang tunai sesuai total pesanan. Pembayaran dilakukan saat barang tiba.
                    Hanya tersedia untuk wilayah tertentu.
                </p>
            </div>

            <label>
                Catatan pesanan <span class="muted">(opsional)</span>
                <textarea name="notes" rows="2" maxlength="1000"
                          placeholder="Contoh: tolong jangan ketuk bel, taruh di depan pintu...">{{ old('notes') }}</textarea>
            </label>

            <div class="form-actions" style="flex-direction:column;gap:12px;">
                <button class="button button-block" id="checkout-submit" type="submit" style="font-size:16px;padding:14px 20px;">
                    Lanjut ke pembayaran
                </button>
                <p style="text-align:center;font-size:12px;color:var(--ink-muted)">
                    Pilih Midtrans untuk pembayaran otomatis, atau metode manual untuk melihat instruksi setelah pesanan dibuat.
                </p>
            </div>
        </form>

        {{-- SUMMARY --}}
        <aside class="summary-card">
            <h2>📦 Pesanan Anda</h2>

            @foreach($items as $item)
                <div class="summary-product">
                    <span>
                        {{ $item->product->name }}
                        <br><small>× {{ $item->quantity }}</small>
                    </span>
                    <strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                </div>
            @endforeach

            <div class="summary-line">
                <span>Subtotal</span>
                <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
            </div>
            <div class="summary-line">
                <span>Ongkos kirim</span>
                <strong id="shipping-cost">Belum dihitung</strong>
            </div>
            <p class="muted" style="font-size:12px;margin:4px 0">Rp1.000 per setiap rentang jarak 10 km.</p>
            <div class="summary-line total-line">
                <span>Total</span>
                <strong id="order-total">Rp {{ number_format($subtotal, 0, ',', '.') }} + ongkir</strong>
            </div>
            <p id="shipping-distance" class="muted" style="font-size:12px"></p>

            <div style="margin-top:20px;display:flex;flex-direction:column;gap:10px;">
                <span style="font-size:12px;color:var(--ink-muted);display:flex;align-items:center;gap:6px;">
                    🔒 Data Anda aman dan terenkripsi
                </span>
                <span style="font-size:12px;color:var(--ink-muted);display:flex;align-items:center;gap:6px;">
                    🚚 Jangkauan pengiriman maksimal 100 km dari pet shop
                </span>
                <span style="font-size:12px;color:var(--ink-muted);display:flex;align-items:center;gap:6px;">
                    💬 Butuh bantuan? <a href="{{ config('payment.whatsapp_url') }}" target="_blank" rel="noopener">Hubungi CS melalui WhatsApp</a>
                </span>
            </div>
        </aside>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
    (function() {
        var select = document.getElementById('payment_method_select');
        var bankBox = document.getElementById('bank_info_box');
        var midtransBox = document.getElementById('midtrans_info_box');
        var codBox  = document.getElementById('cod_info_box');
        var origin = @json($origin);
        var quoteStatus = document.getElementById('shipping-quote-status');
        var costElement = document.getElementById('shipping-cost');
        var totalElement = document.getElementById('order-total');
        var distanceElement = document.getElementById('shipping-distance');
        var submitButton = document.querySelector('button[type="submit"]');
        var subtotal = {{ (int) round($subtotal) }};
        var quoteReady = false;
        var midtransAvailable = @json(filled(config('midtrans.server_key')) && filled(config('midtrans.client_key')));
        var marker;
        var reverseGeocodeTimer;
        var reverseGeocodeController;
        var lastReverseGeocodeAt = 0;

        function toggle() {
            var v = select.value;
            bankBox.style.display = v === 'transfer' ? '' : 'none';
            midtransBox.style.display = v === 'midtrans' ? '' : 'none';
            codBox.style.display  = v === 'cod'      ? '' : 'none';
            submitButton.textContent = v === 'midtrans'
                ? (midtransAvailable ? 'Lanjut ke Pembayaran Midtrans' : 'Midtrans belum dikonfigurasi')
                : v === 'transfer' ? 'Buat Pesanan dengan Transfer Bank'
                : 'Buat Pesanan COD';
            submitButton.disabled = !quoteReady || (v === 'midtrans' && !midtransAvailable);
        }

        select.addEventListener('change', toggle);
        toggle();

        if (!origin || !window.L) {
            document.getElementById('shipping-map').innerHTML = '<div style="padding:16px">Peta tidak tersedia. Periksa koneksi internet atau atur koordinat pet shop terlebih dahulu.</div>';
            submitButton.disabled = true;
            return;
        }

        var map = L.map('shipping-map').setView([origin.latitude, origin.longitude], 12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);
        L.circleMarker([origin.latitude, origin.longitude], {
            radius: 10, color: '#fff', weight: 3, fillColor: '#e8793e', fillOpacity: 1
        }).addTo(map).bindPopup('<strong>MIONG Cat Gallery</strong><br>Lokasi pet shop');

        function reverseGeocode(latlng) {
            window.clearTimeout(reverseGeocodeTimer);
            if (reverseGeocodeController) reverseGeocodeController.abort();
            var wait = Math.max(0, 1100 - (Date.now() - lastReverseGeocodeAt));
            reverseGeocodeTimer = window.setTimeout(function () {
                reverseGeocodeController = new AbortController();
                lastReverseGeocodeAt = Date.now();
                quoteStatus.textContent = 'Mencari nama jalan dari titik peta…';
                var url = 'https://nominatim.openstreetmap.org/reverse?format=jsonv2&addressdetails=1&accept-language=id&lat='
                    + encodeURIComponent(latlng.lat) + '&lon=' + encodeURIComponent(latlng.lng);
                fetch(url, { headers: { 'Accept': 'application/json' }, signal: reverseGeocodeController.signal })
                    .then(function (response) {
                        if (!response.ok) throw new Error('Pencarian alamat belum tersedia. Silakan isi alamat secara manual.');
                        return response.json();
                    })
                    .then(function (place) {
                        var address = place.address || {};
                        var street = address.road || address.pedestrian || address.footway || address.residential || '';
                        var houseNumber = address.house_number || '';
                        var village = address.village || address.suburb || address.neighbourhood || address.hamlet || '';
                        var district = address.city_district || address.county || address.municipality || '';
                        var city = address.city || address.town || address.regency || address.state_district || '';
                        var parts = [street && (street + (houseNumber ? ' No. ' + houseNumber : '')), village, district, city, address.state].filter(Boolean);
                        var addressField = document.querySelector('[name="shipping_address"]');
                        if (parts.length) {
                            addressField.value = parts.join(', ');
                            if (city) document.querySelector('[name="city"]').value = city;
                            if (address.postcode) document.querySelector('[name="postal_code"]').value = address.postcode;
                            quoteStatus.textContent = 'Alamat jalan berhasil diisi dari titik peta. Ongkir dihitung dari lokasi pet shop.';
                        } else if (place.display_name) {
                            addressField.value = place.display_name;
                            quoteStatus.textContent = 'Alamat terdekat berhasil diisi. Mohon periksa nama jalan dan nomor rumah.';
                        } else {
                            quoteStatus.textContent = 'Nama jalan tidak ditemukan. Silakan isi alamat secara manual.';
                        }
                    })
                    .catch(function (error) {
                        if (error.name !== 'AbortError') quoteStatus.textContent = error.message || 'Alamat tidak ditemukan; silakan isi manual.';
                    });
            }, wait);
        }

        function calculateQuote(latlng) {
            document.getElementById('destination_latitude').value = latlng.lat.toFixed(7);
            document.getElementById('destination_longitude').value = latlng.lng.toFixed(7);
            document.getElementById('destination-coordinates').textContent = 'Koordinat tujuan: ' + latlng.lat.toFixed(6) + ', ' + latlng.lng.toFixed(6);
            if (marker) marker.setLatLng(latlng);
            else marker = L.marker(latlng, { draggable: true }).addTo(map);
            marker.off('dragend').on('dragend', function (event) { calculateQuote(event.target.getLatLng()); });
            reverseGeocode(latlng);
            quoteStatus.textContent = 'Menghitung ongkir…';
            quoteReady = false;
            submitButton.disabled = true;

            fetch(@json(route('checkout.quote')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ destination_latitude: latlng.lat, destination_longitude: latlng.lng })
            }).then(function (response) {
                return response.json().then(function (data) {
                    if (!response.ok) throw new Error(data.message || 'Ongkir tidak dapat dihitung untuk titik ini.');
                    return data;
                });
            }).then(function (quote) {
                costElement.textContent = 'Rp ' + Number(quote.shipping_cost).toLocaleString('id-ID');
                totalElement.textContent = 'Rp ' + (subtotal + Number(quote.shipping_cost)).toLocaleString('id-ID');
                distanceElement.textContent = 'Jarak garis lurus ' + quote.distance_km.toLocaleString('id-ID') + ' km';
                quoteStatus.textContent = 'Ongkir berhasil dihitung dari lokasi pet shop.';
                quoteReady = true;
                toggle();
            }).catch(function (error) {
                quoteReady = false;
                costElement.textContent = 'Tidak tersedia';
                totalElement.textContent = 'Periksa titik lokasi';
                distanceElement.textContent = '';
                quoteStatus.textContent = error.message;
            });
        }

        map.on('click', function (event) { calculateQuote(event.latlng); });
        var currentLocationButton = document.getElementById('use-current-location');
        currentLocationButton.addEventListener('click', function () {
            if (!navigator.geolocation) {
                quoteStatus.textContent = 'Browser ini tidak mendukung deteksi lokasi. Silakan pilih titik di peta.';
                return;
            }

            currentLocationButton.disabled = true;
            currentLocationButton.textContent = 'Mencari lokasi perangkat…';
            quoteStatus.textContent = 'Izinkan akses lokasi pada browser untuk menandai posisi Anda.';
            navigator.geolocation.getCurrentPosition(function (position) {
                var currentPoint = L.latLng(position.coords.latitude, position.coords.longitude);
                map.setView(currentPoint, 16);
                calculateQuote(currentPoint);
                currentLocationButton.disabled = false;
                currentLocationButton.textContent = '📍 Gunakan lokasi saya sekarang';
            }, function (error) {
                var message = error.code === 1
                    ? 'Izin lokasi ditolak. Aktifkan izin lokasi browser atau pilih titik di peta.'
                    : error.code === 3
                        ? 'Pencarian lokasi terlalu lama. Coba lagi atau pilih titik di peta.'
                        : 'Lokasi tidak dapat ditemukan. Periksa GPS/perangkat lalu coba lagi.';
                quoteStatus.textContent = message;
                currentLocationButton.disabled = false;
                currentLocationButton.textContent = '📍 Gunakan lokasi saya sekarang';
            }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 30000 });
        });

        var previousLat = document.getElementById('destination_latitude').value;
        var previousLng = document.getElementById('destination_longitude').value;
        if (previousLat && previousLng) {
            var previousPoint = L.latLng(Number(previousLat), Number(previousLng));
            map.fitBounds(L.latLngBounds([[origin.latitude, origin.longitude], previousPoint]).pad(0.25), { maxZoom: 15 });
            calculateQuote(previousPoint);
        }
    })();
    </script>
@endsection
