@extends('layouts.app')

@section('content')
<section id="portofolio" class="active">
    <div class="page-header">
        <div class="tag">Portofolio</div>
        <h2>Cerita Cinta yang <em>Telah Kami Tuliskan</em></h2>
        <p>Setiap foto adalah kenangan yang kami bantu ciptakan untuk pasangan-pasangan bahagia kami.</p>
    </div>
    <div class="section-inner">
        <div class="section-sub">Galeri Foto</div>
        <h2 class="section-title">Momen <em>Berharga</em></h2>
        <div class="divider"></div>
        <div class="galeri-grid">
            <div class="galeri-item tall">
                <div class="galeri-thumb" style="background: linear-gradient(135deg,#E8C4B8,#C9A96E);">♡</div>
                <div class="galeri-overlay"><span class="galeri-label">Reza & Intan — Jogja, 2024</span></div>
            </div>
            <div class="galeri-item">
                <div class="galeri-thumb" style="background: linear-gradient(135deg,#C9A96E,#8A9E8C);">◈</div>
                <div class="galeri-overlay"><span class="galeri-label">Budi & Sari — Solo, 2024</span></div>
            </div>
            <div class="galeri-item">
                <div class="galeri-thumb" style="background: linear-gradient(135deg,#8A9E8C,#E8C4B8);">◎</div>
                <div class="galeri-overlay"><span class="galeri-label">Dimas & Putri — Jogja, 2023</span></div>
            </div>
            <div class="galeri-item">
                <div class="galeri-thumb" style="background: linear-gradient(135deg,#A05C52,#C9A96E);">✦</div>
                <div class="galeri-overlay"><span class="galeri-label">Arif & Lestari — Jogja, 2023</span></div>
            </div>
            <div class="galeri-item tall">
                <div class="galeri-thumb" style="background: linear-gradient(135deg,#E8D5B0,#A05C52);">♡</div>
                <div class="galeri-overlay"><span class="galeri-label">Fajar & Mega — Semarang, 2023</span></div>
            </div>
            <div class="galeri-item">
                <div class="galeri-thumb" style="background: linear-gradient(135deg,#C9967F,#8A9E8C);">◇</div>
                <div class="galeri-overlay"><span class="galeri-label">Hendra & Wulan — Solo, 2022</span></div>
            </div>
        </div>
    </div>

    <!-- Testimoni -->
    <div style="background: var(--cream); padding: 5rem 5%; border-top: 1px solid var(--border);">
        <div style="max-width: 1200px; margin: 0 auto;">
            <div class="section-sub">Testimoni</div>
            <h2 class="section-title">Kata <em>Mereka</em></h2>
            <div class="divider"></div>
            <div class="testimoni-grid">
                <div class="testimoni-card">
                    <p class="testimoni-text">Seraphina benar-benar membuat impian kami menjadi kenyataan. Setiap detail diperhatikan dengan sangat baik. Kami tidak perlu khawatir tentang apapun di hari H!</p>
                    <div class="testimoni-author">Reza & Intan</div>
                    <div class="testimoni-date">Pernikahan Desember 2024</div>
                </div>
                <div class="testimoni-card">
                    <p class="testimoni-text">Tim yang profesional dan penuh kasih. Dekorasi yang mereka buat sangat jauh melampaui ekspektasi kami. Tamu undangan banyak yang memuji keindahan venue.</p>
                    <div class="testimoni-author">Budi & Sari</div>
                    <div class="testimoni-date">Pernikahan Oktober 2024</div>
                </div>
                <div class="testimoni-card">
                    <p class="testimoni-text">Katering dari Seraphina sungguh luar biasa. Menu yang beragam dan lezat, presentasi yang cantik, dan pelayanan yang sangat ramah kepada semua tamu.</p>
                    <div class="testimoni-author">Dimas & Putri</div>
                    <div class="testimoni-date">Pernikahan Agustus 2023</div>
                </div>
                <div class="testimoni-card">
                    <p class="testimoni-text">Dokumentasi foto dan video kami luar biasa bagus! Sinematografi yang mereka buat seperti film Hollywood. Akan kami kenang seumur hidup.</p>
                    <div class="testimoni-author">Arif & Lestari</div>
                    <div class="testimoni-date">Pernikahan Juli 2023</div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection