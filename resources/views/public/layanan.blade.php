@extends('layouts.app')

@section('content')
<section id="layanan" class="active">
    <div class="page-header">
        <div class="tag">Layanan Kami</div>
        <h2>Semua yang Anda Butuhkan <em>Ada di Sini</em></h2>
        <p>Kami menyediakan layanan lengkap untuk memastikan pernikahan Anda berjalan sempurna dari awal hingga akhir.</p>
    </div>
    <div class="section-inner">
        <div class="layanan-grid">
            <div class="layanan-card">
                <div class="layanan-icon">♡</div>
                <h3>Dekorasi & Venue</h3>
                <p>Transformasi ruangan menjadi surga pernikahan impian Anda dengan sentuhan tangan ahli kami.</p>
                <ul class="layanan-list">
                    <li>Konsultasi tema & konsep dekorasi</li>
                    <li>Backdrop & arch arrangement</li>
                    <li>Floral design & centerpieces</li>
                    <li>Lighting artistik</li>
                    <li>Venue styling & dressing</li>
                </ul>
            </div>
            <div class="layanan-card">
                <div class="layanan-icon">◈</div>
                <h3>Katering & Menu</h3>
                <p>Sajian kuliner berkelas dengan presentasi memukau yang menjadi kenangan tersendiri bagi tamu undangan.</p>
                <ul class="layanan-list">
                    <li>Konsultasi menu & food tasting</li>
                    <li>Multi-cuisine options</li>
                    <li>Live cooking station</li>
                    <li>Desain wedding cake</li>
                    <li>Prasmanan & plated service</li>
                </ul>
            </div>
            <div class="layanan-card">
                <div class="layanan-icon">◎</div>
                <h3>Foto & Video</h3>
                <p>Abadikan setiap momen berharga dengan dokumentasi profesional berkualitas sinematik.</p>
                <ul class="layanan-list">
                    <li>Pre-wedding photoshoot</li>
                    <li>Wedding day photography</li>
                    <li>Videografi sinematik</li>
                    <li>Drone aerial footage</li>
                    <li>Same-day edit highlight</li>
                </ul>
            </div>
            <div class="layanan-card">
                <div class="layanan-icon">✦</div>
                <h3>Entertainment</h3>
                <p>Hibur tamu undangan dengan pilihan entertainment yang berkesan dan tak terlupakan.</p>
                <ul class="layanan-list">
                    <li>Live band & musik</li>
                    <li>MC profesional bilingual</li>
                    <li>Tari tradisional Jawa</li>
                    <li>Photo booth & props</li>
                </ul>
            </div>
            <div class="layanan-card">
                <div class="layanan-icon">◇</div>
                <h3>Undangan & Souvenir</h3>
                <p>Kesan pertama yang tak terlupakan dimulai dari undangan yang elegan dan souvenir yang bermakna.</p>
                <ul class="layanan-list">
                    <li>Desain undangan digital & cetak</li>
                    <li>Wedding website</li>
                    <li>Souvenir custom</li>
                    <li>Hampers & gift packaging</li>
                </ul>
            </div>
            <div class="layanan-card">
                <div class="layanan-icon">❋</div>
                <h3>Koordinasi Hari H</h3>
                <p>Tim koordinator berpengalaman siap memastikan semua berjalan sesuai rencana di hari istimewa Anda.</p>
                <ul class="layanan-list">
                    <li>Rundown & timeline planning</li>
                    <li>Koordinator on-site</li>
                    <li>Vendor management</li>
                    <li>Emergency handling</li>
                </ul>
            </div>
        </div>
        <div style="text-align: center; margin-top: 4rem;">
            <button class="btn-primary" onclick="showSection('paket')">Lihat Paket Harga</button>
        </div>
    </div>
</section>
@endsection