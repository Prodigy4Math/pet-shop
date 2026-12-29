<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="MIONG Pet Shop menyediakan makanan, mainan, aksesoris, dan kebutuhan perawatan kucing dengan ongkir terjangkau.">
    <title>@yield('title', 'Beranda') · MIONG Pet Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <!-- ── HEADER ── -->
    @if(request()->routeIs('admin.*'))
    <header class="site-header admin-site-header" id="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="{{ route('admin.dashboard') }}">
                <img class="brand-logo" src="{{ asset('images/miong-cat-gallery-logo.svg') }}" alt="Logo Miong Cat Gallery Batuphat">
                <span>MIONG<small>Ruang Admin</small></span>
            </a>
            <nav class="main-nav" aria-label="Navigasi admin">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.profile.edit') }}">Profil</a>
                <form class="inline-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="nav-button" type="submit">Keluar</button>
                </form>
            </nav>
        </div>
    </header>
    @else
    <header class="site-header" id="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="{{ route('home') }}">
                <img class="brand-logo" src="{{ asset('images/miong-cat-gallery-logo.svg') }}" alt="Logo Miong Cat Gallery Batuphat">
                <span>MIONG<small>Cat Gallery · Batuphat</small></span>
            </a>

            <!-- Desktop Nav -->
            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('shop.index') }}">Produk</a>
                @auth
                    <span class="nav-cart-wrap">
                        <a href="{{ route('cart.index') }}">Keranjang</a>
                        @php
                            $cartCount = auth()->user()->carts()->count();
                        @endphp
                        @if($cartCount > 0)
                            <span class="cart-badge">{{ $cartCount > 9 ? '9+' : $cartCount }}</span>
                        @endif
                    </span>
                    <a href="{{ route('orders.index') }}">Pesanan</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}">Admin</a>
                    @endif
                    <form class="inline-form" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="nav-button" type="submit">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                    <a class="button button-small" href="{{ route('register') }}" style="margin-left:4px">Daftar</a>
                @endauth
            </nav>

            <!-- Hamburger (mobile) -->
            <button class="hamburger" id="hamburger" aria-label="Buka menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>

    <!-- ── MOBILE DRAWER ── -->
    <nav class="mobile-nav-drawer" id="mobile-drawer" aria-label="Menu mobile">
        <a href="{{ route('home') }}">🏠&nbsp; Beranda</a>
        <a href="{{ route('shop.index') }}">🛍️&nbsp; Produk</a>
        @auth
            <a href="{{ route('cart.index') }}">
                🛒&nbsp; Keranjang
                @php $cartCountMobile = auth()->user()->carts()->count(); @endphp
                @if($cartCountMobile > 0)
                    <span class="cart-badge" style="position:static;display:inline-flex;margin-left:4px;transform:none;animation:none;">{{ $cartCountMobile }}</span>
                @endif
            </a>
            <a href="{{ route('orders.index') }}">📦&nbsp; Pesanan</a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}">⚙️&nbsp; Admin</a>
            @endif
            <div class="mobile-nav-divider"></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">🚪&nbsp; Keluar</button>
            </form>
        @else
            <div class="mobile-nav-divider"></div>
            <a href="{{ route('login') }}">🔑&nbsp; Masuk</a>
            <a href="{{ route('register') }}">✨&nbsp; Daftar Sekarang</a>
        @endauth
    </nav>
    @endif

    <!-- ── MAIN ── -->
    <main class="container main-content">
        @if(session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error" role="alert">
                <strong>Periksa kembali:</strong>
                <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>

    <!-- ── FOOTER ── -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-main">
                <div class="footer-brand">
                    <a class="brand" href="{{ route('home') }}">
                        <img class="brand-logo" src="{{ asset('images/miong-cat-gallery-logo.svg') }}" alt="Logo Miong Cat Gallery Batuphat">
                        <span>MIONG<small>Cat Gallery · Batuphat</small></span>
                    </a>
                    <p>Makanan, mainan, aksesoris, dan perlengkapan kucing dengan harga serta ongkir terjangkau.</p>
                    <div class="footer-socials">
                        <a class="footer-social-btn" href="#" title="Instagram" aria-label="Instagram MIONG">📸</a>
                        <a class="footer-social-btn" href="{{ config('payment.whatsapp_url') }}" title="WhatsApp" aria-label="Hubungi MIONG melalui WhatsApp" target="_blank" rel="noopener">💬</a>
                        <a class="footer-social-btn" href="#" title="TikTok" aria-label="TikTok MIONG">🎵</a>
                    </div>
                </div>

                <div class="footer-col">
                    <h4>Toko</h4>
                    <a href="{{ route('shop.index') }}">Semua Produk</a>
                    <a href="{{ route('shop.index') }}">Semua Kebutuhan Kucing</a>
                </div>

                <div class="footer-col">
                    <h4>Akun</h4>
                    @auth
                        <a href="{{ route('orders.index') }}">Pesanan Saya</a>
                        <a href="{{ route('cart.index') }}">Keranjang</a>
                    @else
                        <a href="{{ route('login') }}">Masuk</a>
                        <a href="{{ route('register') }}">Daftar</a>
                    @endauth
                </div>

                <div class="footer-col">
                    <h4>Bantuan</h4>
                    <a href="#">Cara Pesan</a>
                    <a href="#">Pengiriman</a>
                    <a href="#">Pembayaran</a>
                    <a href="{{ config('payment.whatsapp_url') }}" target="_blank" rel="noopener">Hubungi via WhatsApp</a>
                </div>
            </div>

            <div class="footer-bottom">
                <strong>🐾 MIONG Pet Shop</strong>
                <span>&copy; {{ date('Y') }} MIONG. All rights reserved. Dibuat dengan ❤️ untuk anabul Anda.</span>
            </div>
        </div>
    </footer>

    <!-- ── CHATBOT ── -->
    <section class="miong-chatbot" aria-label="Asisten MIONG">
        <div class="miong-chat-panel" id="miong-chat-panel" hidden>
            <header class="miong-chat-header">
                <div class="miong-chat-avatar" aria-hidden="true">🐱</div>
                <div><strong>Asisten MIONG</strong><small>Siap membantu kebutuhan kucing</small></div>
                <button type="button" id="miong-chat-close" class="miong-chat-close" aria-label="Tutup chatbot">×</button>
            </header>
            <div class="miong-chat-messages" id="miong-chat-messages" aria-live="polite" aria-relevant="additions">
                <div class="miong-chat-message bot">Halo! Saya asisten MIONG. Tanyakan produk kucing, stok, harga, atau ongkir. Untuk kondisi kesehatan, silakan konsultasi dengan dokter hewan.</div>
            </div>
            <div class="miong-chat-suggestions" id="miong-chat-suggestions">
                <button type="button" data-prompt="Bagaimana cara menghitung ongkir?">Info ongkir</button>
                <button type="button" data-prompt="Tampilkan rekomendasi produk kucing yang tersedia.">Cari produk</button>
            </div>
            <form class="miong-chat-form" id="miong-chat-form">
                <label class="sr-only" for="miong-chat-input">Pesan untuk asisten MIONG</label>
                <input id="miong-chat-input" name="message" maxlength="1000" autocomplete="off" placeholder="Tulis pertanyaan…" required>
                <button type="submit" aria-label="Kirim pesan">➤</button>
            </form>
            <p class="miong-chat-note">Asisten memakai model AI open-source. Jawaban dapat keliru; periksa detail sebelum memesan.</p>
        </div>
        <button class="miong-chat-launcher" id="miong-chat-open" type="button" aria-expanded="false" aria-controls="miong-chat-panel">
            <span aria-hidden="true">💬</span><span class="miong-chat-launcher-label">Chat MIONG</span>
        </button>
    </section>

    <!-- ── SCRIPTS ── -->
    <script>
    (function () {
        // Hamburger toggle
        var btn    = document.getElementById('hamburger');
        var drawer = document.getElementById('mobile-drawer');

        if (!btn || !drawer) return;

        function openDrawer() {
            btn.classList.add('open');
            drawer.classList.add('open');
            btn.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        }
        function closeDrawer() {
            btn.classList.remove('open');
            drawer.classList.remove('open');
            btn.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        }

        btn.addEventListener('click', function () {
            if (btn.classList.contains('open')) {
                closeDrawer();
            } else {
                openDrawer();
            }
        });

        // Close drawer when any link inside is clicked (navigation happens naturally)
        drawer.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeDrawer);
        });

        // Close drawer when clicking outside
        document.addEventListener('click', function (e) {
            if (drawer.classList.contains('open') &&
                !drawer.contains(e.target) &&
                !btn.contains(e.target)) {
                closeDrawer();
            }
        });

        // Sticky header shadow on scroll
        var header = document.getElementById('site-header');
        window.addEventListener('scroll', function () {
            header.classList.toggle('scrolled', window.scrollY > 12);
        }, { passive: true });

        // Highlight active nav link (pathname-based, safe)
        var currentPath = window.location.pathname;
        document.querySelectorAll('.main-nav > a:not(.button), .main-nav .nav-cart-wrap > a').forEach(function (link) {
            try {
                var linkPath = new URL(link.href).pathname;
                if (linkPath === currentPath) {
                    link.classList.add('active');
                }
            } catch (e) {}
        });

        // Auto-dismiss alerts after 5s
        document.querySelectorAll('.alert').forEach(function(alert) {
            setTimeout(function() {
                alert.style.transition = 'opacity .5s ease, max-height .5s ease, margin .5s ease, padding .5s ease';
                alert.style.opacity = '0';
                alert.style.maxHeight = '0';
                alert.style.margin = '0';
                alert.style.padding = '0';
                setTimeout(function() { alert.remove(); }, 520);
            }, 5000);
        });
    })();
    </script>
    <script>
    (function () {
        var panel = document.getElementById('miong-chat-panel');
        var openButton = document.getElementById('miong-chat-open');
        var closeButton = document.getElementById('miong-chat-close');
        var form = document.getElementById('miong-chat-form');
        var input = document.getElementById('miong-chat-input');
        var feed = document.getElementById('miong-chat-messages');
        var suggestions = document.getElementById('miong-chat-suggestions');
        var messages = [];
        var busy = false;

        function setOpen(isOpen) {
            panel.hidden = !isOpen;
            openButton.setAttribute('aria-expanded', String(isOpen));
            if (isOpen) input.focus();
        }

        function addMessage(text, sender, citations) {
            var bubble = document.createElement('div');
            bubble.className = 'miong-chat-message ' + sender;
            bubble.textContent = text;
            feed.appendChild(bubble);
            if (Array.isArray(citations) && citations.length) {
                var sourceList = document.createElement('div');
                sourceList.className = 'miong-chat-sources';
                var label = document.createElement('strong');
                label.textContent = 'Sumber:';
                sourceList.appendChild(label);
                citations.forEach(function (citation) {
                    try {
                        var sourceUrl = new URL(citation.url);
                        if (sourceUrl.protocol !== 'https:') return;
                        var link = document.createElement('a');
                        link.href = sourceUrl.href;
                        link.textContent = citation.title || sourceUrl.hostname;
                        link.target = '_blank';
                        link.rel = 'noopener noreferrer';
                        sourceList.appendChild(link);
                    } catch (e) {}
                });
                if (sourceList.querySelector('a')) feed.appendChild(sourceList);
            }
            feed.scrollTop = feed.scrollHeight;
            return bubble;
        }

        function sendMessage(text) {
            if (busy || !text.trim()) return;
            busy = true;
            suggestions.hidden = true;
            messages.push({ role: 'user', content: text.trim() });
            addMessage(text.trim(), 'user');
            var pending = addMessage('Sedang menyiapkan jawaban…', 'bot pending');
            form.querySelector('button').disabled = true;

            fetch(@json(route('chatbot.reply')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ messages: messages.slice(-10) })
            }).then(function (response) {
                return response.json().then(function (data) {
                    if (!response.ok) throw new Error(data.message || 'Pesan belum dapat dikirim.');
                    return data;
                });
            }).then(function (data) {
                pending.remove();
                messages.push({ role: 'assistant', content: data.reply });
                addMessage(data.reply, 'bot', data.citations);
            }).catch(function (error) {
                pending.remove();
                addMessage(error.message || 'Koneksi chatbot terganggu. Coba lagi sebentar.', 'bot');
            }).finally(function () {
                busy = false;
                form.querySelector('button').disabled = false;
                input.focus();
            });
        }

        openButton.addEventListener('click', function () { setOpen(panel.hidden); });
        closeButton.addEventListener('click', function () { setOpen(false); });
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            var text = input.value;
            input.value = '';
            sendMessage(text);
        });
        suggestions.querySelectorAll('button').forEach(function (button) {
            button.addEventListener('click', function () { sendMessage(button.dataset.prompt || ''); });
        });
    })();
    </script>
</body>
</html>
