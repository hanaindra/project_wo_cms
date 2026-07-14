@extends('layouts.app')

@section('content')
<section id="tentang" class="active">
    <div class="page-header">
        <div class="tag">Tentang Kami</div>
        <h2>Kisah di Balik <em>Setiap Pernikahan</em></h2>
        <p>Kami adalah tim yang berdedikasi untuk mewujudkan hari paling istimewa dalam hidup Anda.</p>
    </div>
    <div class="section-inner">
        <div class="about-grid">
            <div class="about-img-frame">♡</div>
            <div class="about-text">
                <h3>Visi & <em>Misi</em> Kami</h3>
                <p><strong style="color:var(--rose)">Visi:</strong> Menjadi wedding organizer terpercaya di Yogyakarta yang dikenal karena keindahan, keeleganan, dan profesionalisme dalam setiap pernikahan yang kami tangani.</p>
                <p><strong style="color:var(--rose)">Misi:</strong> Kami berkomitmen untuk memahami setiap impian pasangan dan mewujudkannya dengan detail yang sempurna, pelayanan yang tulus, dan kreativitas tanpa batas.</p>
                <p>Berdiri sejak 2012, Seraphina Wedding Organizer telah menangani lebih dari 500 pernikahan di Yogyakarta, Solo, dan sekitarnya. Setiap pernikahan kami perlakukan sebagai karya seni tersendiri.</p>
                <div style="margin-top:2rem;">
                    <button class="btn-primary" onclick="showSection('kontak')">Hubungi Kami</button>
                </div>
            </div>
        </div>

        <div class="about-values">
            <div class="value-card">
                <div class="value-icon">♡</div>
                <h4>Penuh Kasih</h4>
                <p>Setiap pernikahan kami tangani dengan sepenuh hati dan dedikasi penuh.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">◈</div>
                <h4>Profesional</h4>
                <p>Tim kami terlatih dan berpengalaman untuk memastikan segala hal berjalan sempurna.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">◎</div>
                <h4>Kreatif</h4>
                <p>Kami selalu menghadirkan ide-ide segar dan konsep unik untuk setiap pasangan.</p>
            </div>
        </div>

        <div style="margin-top: 4rem;">
            <div class="section-sub">Tim Kami</div>
            <h2 class="section-title">Orang-orang <em>Berdedikasi</em> di Balik Layar</h2>
            <div class="divider"></div>
            <div class="team-grid">
                <div class="team-card">
                    <div class="team-photo">S</div>
                    <h4>Sarah Andini</h4>
                    <p>Founder & Lead Organizer</p>
                </div>
                <div class="team-card">
                    <div class="team-photo">R</div>
                    <h4>Rizky Pratama</h4>
                    <p>Creative Director</p>
                </div>
                <div class="team-card">
                    <div class="team-photo">A</div>
                    <h4>Anisa Dewi</h4>
                    <p>Venue & Decoration Specialist</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection