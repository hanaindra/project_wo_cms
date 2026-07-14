@extends('layouts.app')

@section('content')
<section id="beranda" class="active">
    <div id="hero">
        <div class="hero-bg"></div>
        <div class="hero-ornament">
            <div class="hero-ornament-inner">♡</div>
        </div>
        <div class="hero-content">
            <div class="hero-tag fade-up">Wedding Organizer Yogyakarta</div>
            <h1 class="fade-up delay-1">Hari Istimewa <em>yang Tak Terlupakan</em></h1>
            <p class="hero-desc fade-up delay-2">Kami hadir untuk mengubah impian pernikahan Anda menjadi kenyataan yang indah — dengan sentuhan elegan, detail yang sempurna, dan momen yang abadi.</p>
            <div class="hero-btns fade-up delay-3">
                <button class="btn-primary" onclick="showSection('paket')">Lihat Paket</button>
                <button class="btn-outline" onclick="showSection('portofolio')">Lihat Portofolio</button>
            </div>
            <div class="hero-stats fade-up delay-4">
                <div>
                    <div class="hero-stat-num">500+</div>
                    <div class="hero-stat-label">Pasangan Bahagia</div>
                </div>
                <div>
                    <div class="hero-stat-num">12+</div>
                    <div class="hero-stat-label">Tahun Pengalaman</div>
                </div>
                <div>
                    <div class="hero-stat-num">98%</div>
                    <div class="hero-stat-label">Kepuasan Klien</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profil Singkat -->
    <div style="background: var(--cream); padding: 5rem 5%; border-top: 1px solid var(--border);">
        <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: 1fr 2fr; gap: 5%; align-items: center;">
            <div>
                <div class="section-sub">Tentang Kami</div>
                <h2 class="section-title">Menghadirkan <em>Keindahan</em> di Setiap Momen</h2>
                <div class="divider"></div>
            </div>
            <div>
                <p style="color: var(--text-muted); line-height: 1.85; margin-bottom: 1.25rem;">Seraphina Wedding Organizer berdiri sejak 2012 di Yogyakarta, dengan komitmen penuh untuk mewujudkan pernikahan impian setiap pasangan. Kami memahami bahwa setiap cinta memiliki ceritanya sendiri.</p>
                <p style="color: var(--text-muted); line-height: 1.85; margin-bottom: 1.5rem;">Dengan tim profesional berpengalaman, kami menangani setiap detail — dari dekorasi, katering, hingga dokumentasi — agar Anda bisa menikmati hari istimewa tanpa kekhawatiran.</p>
                <button class="btn-outline" onclick="showSection('tentang')">Pelajari Lebih Lanjut</button>
            </div>
        </div>
    </div>

    <!-- Layanan Unggulan -->
    <div style="padding: 5rem 5%;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <div style="text-align: center; margin-bottom: 3rem;">
                <div class="section-sub">Layanan Kami</div>
                <h2 class="section-title">Layanan <em>Unggulan</em></h2>
            </div>
            <div class="layanan-grid">
                <div class="layanan-card" onclick="showSection('layanan')">
                    <div class="layanan-icon">♡</div>
                    <h3>Dekorasi & Venue</h3>
                    <p>Dekorasi eksklusif yang disesuaikan dengan tema dan impian Anda, dari konsep modern hingga tradisional Jawa.</p>
                </div>
                <div class="layanan-card" onclick="showSection('layanan')">
                    <div class="layanan-icon">◈</div>
                    <h3>Katering & Menu</h3>
                    <p>Hidangan lezat dengan presentasi memukau untuk memanjakan selera tamu undangan Anda.</p>
                </div>
                <div class="layanan-card" onclick="showSection('layanan')">
                    <div class="layanan-icon">◎</div>
                    <h3>Foto & Video</h3>
                    <p>Dokumentasi profesional yang mengabadikan setiap momen berharga pernikahan Anda selamanya.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection