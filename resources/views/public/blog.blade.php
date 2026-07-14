@extends('layouts.app')

@section('content')
<section id="blog" class="active">
    <div class="page-header">
        <div class="tag">Blog & Inspirasi</div>
        <h2>Tips & Inspirasi <em>Pernikahan</em></h2>
        <p>Temukan ide, inspirasi, dan panduan praktis untuk pernikahan impian Anda.</p>
    </div>
    <div class="section-inner" id="blogList">
        <div class="blog-grid">
            <div class="blog-card" onclick="showBlogDetail(0)">
                <div class="blog-thumb">♡</div>
                <div class="blog-cat">Inspirasi Dekorasi</div>
                <h3>10 Tema Pernikahan Paling Populer di 2025</h3>
                <p>Dari konsep bohemian rustic hingga royal ballroom, temukan tema pernikahan yang paling pas untuk Anda.</p>
                <div class="blog-meta"><span>15 Maret 2025</span><span>5 menit baca</span></div>
            </div>
            <div class="blog-card" onclick="showBlogDetail(1)">
                <div class="blog-thumb">◈</div>
                <div class="blog-cat">Tips Pernikahan</div>
                <h3>Panduan Lengkap Menyusun Anggaran Pernikahan</h3>
                <p>Cara cerdas mengalokasikan budget pernikahan agar semua kebutuhan terpenuhi tanpa over budget.</p>
                <div class="blog-meta"><span>1 Maret 2025</span><span>7 menit baca</span></div>
            </div>
            <div class="blog-card" onclick="showBlogDetail(2)">
                <div class="blog-thumb">◎</div>
                <div class="blog-cat">Venue</div>
                <h3>5 Venue Pernikahan Terbaik di Yogyakarta</h3>
                <p>Rekomendasi venue pernikahan terbaik di Yogyakarta dengan berbagai pilihan kapasitas dan konsep.</p>
                <div class="blog-meta"><span>20 Februari 2025</span><span>6 menit baca</span></div>
            </div>
            <div class="blog-card" onclick="showBlogDetail(3)">
                <div class="blog-thumb">✦</div>
                <div class="blog-cat">Gaun & Busana</div>
                <h3>Tren Gaun Pengantin 2025: Minimalis & Elegan</h3>
                <p>Koleksi gaun pengantin terkini yang memadukan estetika modern dengan sentuhan tradisional yang timeless.</p>
                <div class="blog-meta"><span>10 Februari 2025</span><span>4 menit baca</span></div>
            </div>
            <div class="blog-card" onclick="showBlogDetail(4)">
                <div class="blog-thumb">◇</div>
                <div class="blog-cat">Katering</div>
                <h3>Menu Pernikahan yang Disukai Semua Usia</h3>
                <p>Panduan memilih menu katering pernikahan yang dapat memuaskan selera tamu dari berbagai kalangan.</p>
                <div class="blog-meta"><span>28 Januari 2025</span><span>5 menit baca</span></div>
            </div>
            <div class="blog-card" onclick="showBlogDetail(5)">
                <div class="blog-thumb">❋</div>
                <div class="blog-cat">Tips Pernikahan</div>
                <h3>Checklist 6 Bulan Sebelum Hari Pernikahan</h3>
                <p>Daftar lengkap hal-hal yang perlu dipersiapkan 6 bulan sebelum hari H agar tidak ada yang terlewat.</p>
                <div class="blog-meta"><span>15 Januari 2025</span><span>8 menit baca</span></div>
            </div>
        </div>
    </div>

    <!-- Blog Detail -->
    <div id="blogDetail" style="display:none;">
        <div class="blog-detail">
            <div class="blog-detail-back" onclick="hideBlogDetail()">← Kembali ke Blog</div>
            <div class="blog-cat" id="detailCat" style="margin-bottom:.5rem;"></div>
            <h1 id="detailTitle"></h1>
            <div class="blog-detail-meta" id="detailMeta"></div>
            <div class="blog-detail-body" id="detailBody"></div>
        </div>
    </div>
</section>
@endsection