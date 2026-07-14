<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Seraphina Wedding Organizer — Yogyakarta</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <nav id="navbar">
        <a class="nav-logo" href="{{ url('/') }}">Seraphina <span>Wedding</span></a>
        <ul class="nav-links">
            <li><a href="{{ url('/') }}">Beranda</a></li>
            <li><a href="{{ url('/tentang') }}">Tentang</a></li>
            <li><a href="{{ url('/layanan') }}">Layanan</a></li>
            <li><a href="{{ url('/portofolio') }}">Portofolio</a></li>
            <li><a href="{{ url('/paket') }}">Paket</a></li>
            <li><a href="{{ url('/vendor') }}">Vendor</a></li>
            <li><a href="{{ url('/blog') }}">Blog</a></li>
            <li><a href="{{ url('/kontak') }}">Kontak</a></li>
            <li class="nav-item">
                <a class="nav-link fw-bold" href="{{ route('booking.riwayat') }}" style="color: #8c6b64;">
                    📜 RIWAYAT BOOKING
                </a>
            </li>
        </ul>
        @auth
        <div style="display: flex; align-items: center; gap: 1rem;">
            <span style="font-size: 12px; font-weight: 500; text-transform: uppercase; letter-spacing: .1em; color: var(--rose-deep);">
                Halo, {{ Auth::user()->name }}
            </span>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="nav-cta" style="background: none; cursor: pointer; padding: 8px 16px;">Logout</button>
            </form>
        </div>
        @else
        <div style="display: flex; align-items: center; gap: 0.5rem;">
            <a class="nav-cta" href="{{ route('login') }}" style="padding: 8px 16px;">Login</a>
            <a class="nav-cta" href="{{ route('register') }}" style="background: var(--gold); color: var(--warm-white); padding: 8px 16px;">Daftar</a>
        </div>
        @endauth
        <button class="nav-toggle" onclick="toggleMenu()" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </nav>

    <div class="mobile-menu" id="mobileMenu">
        <a href="{{ url('/') }}" onclick="toggleMenu()">Beranda</a>
        <a href="{{ url('/tentang') }}" onclick="toggleMenu()">Tentang Kami</a>
        <a href="{{ url('/layanan') }}" onclick="toggleMenu()">Layanan</a>
        <a href="{{ url('/portofolio') }}" onclick="toggleMenu()">Portofolio</a>
        <a href="{{ url('/paket') }}" onclick="toggleMenu()">Paket Harga</a>
        <a href="{{ url('/vendor') }}" onclick="toggleMenu()">Vendor</a>
        <a href="{{ url('/blog') }}" onclick="toggleMenu()">Blog</a>
        <a href="{{ url('/kontak') }}" onclick="toggleMenu()">Kontak</a>
        <a href="{{ route('booking.riwayat') }}" onclick="toggleMenu()"> Riwayat Booking </a>
        <hr style="border: 0; border-top: 1px solid var(--border); margin: 1rem 0;">
        @auth
        <p style="font-size: 16px; color: var(--text-muted);">Masuk sebagai: <b>{{ Auth::user()->name }}</b></p>
        <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
            @csrf
            <button type="submit" style="font-family: var(--serif); font-size: 24px; color: var(--rose); background: none; border: none; cursor: pointer; text-align: left; width: 100%; padding-bottom: 1rem;">
                Keluar (Logout)
            </button>
        </form>
        @else
        <a href="{{ route('login') }}" onclick="toggleMenu()">Masuk (Login)</a>
        <a href="{{ route('register') }}" onclick="toggleMenu()" style="color: var(--gold);">Daftar Akun</a>
        @endauth
    </div>

    <main style="min-height: 80vh;">
        @yield('content')
    </main>

    <footer>
        <div class="footer-top">
            <div class="footer-brand">
                <div class="logo">Seraphina <span>Wedding</span></div>
                <p>Mewujudkan pernikahan impian Anda dengan sentuhan elegan dan penanganan penuh kasih sejak 2012 di Yogyakarta.</p>
                <div class="footer-socials">
                    <a class="social-link">ig</a>
                    <a class="social-link">fb</a>
                    <a class="social-link">yt</a>
                    <a class="social-link">tt</a>
                    <a class="social-link">pt</a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Navigasi</h4>
                <ul class="footer-links">
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ url('/tentang') }}">Tentang Kami</a></li>
                    <li><a href="{{ url('/layanan') }}">Layanan</a></li>
                    <li><a href="{{ url('/portofolio') }}">Portofolio</a></li>
                    <li><a href="{{ url('/paket') }}">Paket Harga</a></li>
                    <li><a href="{{ url('/vendor') }}">Vendor</a></li>
                    <li><a href="{{ url('/blog') }}">Blog</a></li>
                    <li><a href="{{ url('/kontak') }}">Kontak</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Layanan</h4>
                <ul class="footer-links">
                    <li><a>Dekorasi & Venue</a></li>
                    <li><a>Katering & Menu</a></li>
                    <li><a>Foto & Video</a></li>
                    <li><a>Entertainment</a></li>
                    <li><a>Undangan & Souvenir</a></li>
                    <li><a>Koordinasi Hari H</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Kontak</h4>
                <ul class="footer-links">
                    <li><a>📍 Jl. Malioboro 88, Jogja</a></li>
                    <li><a>📞 +62 274 555 8888</a></li>
                    <li><a>✉ hello@seraphinawedding.id</a></li>
                    <li><a>⏰ Senin–Sabtu, 09–18</a></li>
                </ul>
                <div style="margin-top:1.5rem; font-size:13px; color:rgba(255,255,255,0.5);">
                    Area Layanan:<br>Yogyakarta · Solo · Semarang
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 Seraphina Wedding Organizer. All rights reserved.</p>
            <div class="footer-legal">
                <a>Kebijakan Privasi</a>
                <a>Syarat & Ketentuan</a>
            </div>
        </div>
    </footer>
    <div class="selection-tray" id="selectionTray" style="background-color: #704235; border-top: 2px solid #e6cbb7; position: fixed; bottom: 0; left: 0; width: 100%; z-index: 9999; padding: 15px 0;">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;">

            <div class="tray-info" style="display: flex; gap: 2rem; align-items: center; color: #fff; font-family: 'Jost', sans-serif;">
                <span id="trayPaketInfo" style="font-size: 14px;"><b style="color: #e6cbb7;">Paket:</b> belum dipilih</span>
                <span id="trayVendorInfo" style="font-size: 14px;"><b style="color: #e6cbb7;">Vendor:</b> 0 dipilih</span>
                <span class="tray-total" style="font-size: 18px; font-weight: 500; color: #f3e5ab;">Total: <span id="trayTotal">Rp 0</span></span>
            </div>

            <div style="display: flex; align-items: center; gap: 15px;">
                <a href="{{ route('paket') }}#reservasiWrap" class="tray-btn"
                    style="display: inline-block; text-align: center; text-decoration: none; font-family: 'Jost', sans-serif; font-weight: 500; text-transform: uppercase; font-size: 13px; letter-spacing: 0.5px; padding: 10px 25px; color: #704235; background-color: #e6cbb7; border: 1px solid #e6cbb7; transition: 0.3s;">
                    Lanjutkan ke Reservasi →
                </a>

                <button type="button"
                    onclick="closeSelectionTray()"
                    style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; rounded-radius: 50%; border-radius: 50%; background-color: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.3); color: #e6cbb7; cursor: pointer; transition: 0.3s; font-size: 22px; line-height: 0; padding-bottom: 4px;"
                    onmouseover="this.style.backgroundColor='rgba(255,255,255,0.2)'; this.style.color='#fff';"
                    onmouseout="this.style.backgroundColor='rgba(255,255,255,0.1)'; this.style.color='#e6cbb7';">
                    &times;
                </button>
            </div>

        </div>
    </div>

    <script>
        function closeSelectionTray() {
            // Memanggil ID yang benar yaitu 'selectionTray'
            var tray = document.getElementById('selectionTray');
            if (tray) {
                tray.style.setProperty('display', 'none', 'important');
            }
        }
    </script>

    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>