@extends('layouts.app')

@section('content')
<section id="kontak" class="active">
    <div class="page-header">
        <div class="tag">Hubungi Kami</div>
        <h2>Mari Mulai <em>Perjalanan Cinta</em> Anda</h2>
        <p>Konsultasi gratis dengan tim kami untuk mulai merencanakan pernikahan impian Anda.</p>
    </div>
    <div class="section-inner">
        <div class="kontak-grid">
            <div class="kontak-info">
                <h3>Senang <em>Mendengar</em> dari Anda</h3>
                <p>Tim kami siap membantu Anda merencanakan pernikahan dari awal. Jangan ragu untuk menghubungi kami kapan saja.</p>

                <div class="kontak-item">
                    <div class="kontak-item-icon">📍</div>
                    <div class="kontak-item-text">
                        <strong>Alamat</strong>
                        <span>Jl. Malioboro No. 88, Yogyakarta 55213</span>
                    </div>
                </div>
                <div class="kontak-item">
                    <div class="kontak-item-icon">📞</div>
                    <div class="kontak-item-text">
                        <strong>Telepon</strong>
                        <span>+62 274 555 8888</span>
                    </div>
                </div>
                <div class="kontak-item">
                    <div class="kontak-item-icon">✉</div>
                    <div class="kontak-item-text">
                        <strong>Email</strong>
                        <span>hello@seraphinawedding.id</span>
                    </div>
                </div>

                <a class="wa-btn" href="#">
                    <span style="font-size:18px;">💬</span>
                    Chat via WhatsApp
                </a>

                <div style="margin-top: 2.5rem;">
                    <h4 style="font-family: var(--serif); font-size: 20px; color: var(--rose-deep); margin-bottom: 1rem;">Jam Operasional</h4>
                    <div class="jam-item"><span>Senin – Jumat</span><span>09.00 – 18.00</span></div>
                    <div class="jam-item"><span>Sabtu</span><span>09.00 – 16.00</span></div>
                    <div class="jam-item"><span>Minggu</span><span>Konsultasi via WA</span></div>
                </div>
            </div>

            <div class="kontak-form">
                <h3 style="font-family: var(--serif); font-size: 24px; color: var(--rose-deep); margin-bottom: 1.5rem;">Kirim Pesan</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Calon Pengantin Pria</label>
                        <input type="text" placeholder="Nama lengkap">
                    </div>
                    <div class="form-group">
                        <label>Nama Calon Pengantin Wanita</label>
                        <input type="text" placeholder="Nama lengkap">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Nomor WhatsApp</label>
                        <input type="tel" placeholder="+62 8xx xxxx xxxx">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" placeholder="email@contoh.com">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal Pernikahan</label>
                        <input type="date">
                    </div>
                    <div class="form-group">
                        <label>Paket yang Diminati</label>
                        <select>
                            <option value="">Pilih paket...</option>
                            <option>Silver — Mulai 15 Juta</option>
                            <option>Gold — Mulai 30 Juta</option>
                            <option>Premium — Mulai 60 Juta</option>
                            <option>Custom / Konsultasi Dulu</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Perkiraan Jumlah Tamu</label>
                    <select>
                        <option>50 – 100 tamu</option>
                        <option>100 – 200 tamu</option>
                        <option>200 – 500 tamu</option>
                        <option>500+ tamu</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Ceritakan Impian Pernikahan Anda</label>
                    <textarea rows="4" placeholder="Tema yang diinginkan, venue impian, hal spesial yang ingin diwujudkan..."></textarea>
                </div>
                <button class="btn-primary" style="width:100%" onclick="submitForm()">Kirim Pesan</button>
                <div class="form-success" id="formSuccess">
                    ✓ Pesan Anda telah terkirim! Tim kami akan menghubungi Anda dalam 1×24 jam.
                </div>
            </div>
        </div>
    </div>
</section>
@endsection