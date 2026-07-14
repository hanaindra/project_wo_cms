@extends('layouts.app')

@section('content')
<section id="vendor" class="active">
    <div class="page-header">
        <div class="tag">Sistem Vendor</div>
        <h2>Vendor <em>Mitra Terpercaya</em></h2>
        <p>Pilih vendor terbaik dari mitra kami yang telah berpengalaman menangani ratusan pernikahan berkualitas.</p>
    </div>
    <div class="section-inner">

        <!-- MUA -->
        <div class="vendor-cat-group">
            <div class="vendor-cat-title">Make Up Artist (MUA)</div>
            <div class="vendor-cat-sub">Riasan pengantin profesional</div>
            <div class="vendor-grid">
                <div class="vendor-card" data-vendor-id="mua-1">
                    <span class="vendor-card-badge">✓ Dipilih</span>
                    <div class="vendor-thumb">M</div>
                    <h4>Mawar Beauty Studio</h4>
                    <div class="vendor-meta">Yogyakarta · ⭐ 4.9 (210 ulasan)</div>
                    <div class="vendor-price">Mulai dari <strong>Rp 3.500.000</strong></div>
                    <button class="btn-vendor" onclick="toggleVendor('Mawar Beauty Studio', 3500000, this)">Pilih Vendor</button>
                </div>
                <div class="vendor-card" data-vendor-id="mua-2">
                    <span class="vendor-card-badge">✓ Dipilih</span>
                    <div class="vendor-thumb">G</div>
                    <h4>Glow by Citra</h4>
                    <div class="vendor-meta">Yogyakarta · ⭐ 4.8 (180 ulasan)</div>
                    <div class="vendor-price">Mulai dari <strong>Rp 2.800.000</strong></div>
                    <button class="btn-vendor" onclick="toggleVendor('Glow by Citra', 2800000, this)">Pilih Vendor</button>
                </div>
                <div class="vendor-card" data-vendor-id="mua-3">
                    <span class="vendor-card-badge">✓ Dipilih</span>
                    <div class="vendor-thumb">L</div>
                    <h4>Luna Makeup Artistry</h4>
                    <div class="vendor-meta">Solo · ⭐ 4.9 (150 ulasan)</div>
                    <div class="vendor-price">Mulai dari <strong>Rp 4.200.000</strong></div>
                    <button class="btn-vendor" onclick="toggleVendor('Luna Makeup Artistry', 4200000, this)">Pilih Vendor</button>
                </div>
            </div>
        </div>

        <!-- DEKORASI -->
        <div class="vendor-cat-group">
            <div class="vendor-cat-title">Dekorasi</div>
            <div class="vendor-cat-sub">Dekorasi venue & florist</div>
            <div class="vendor-grid">
                <div class="vendor-card" data-vendor-id="dek-1">
                    <span class="vendor-card-badge">✓ Dipilih</span>
                    <div class="vendor-thumb">B</div>
                    <h4>Bloom Decoration</h4>
                    <div class="vendor-meta">Yogyakarta · ⭐ 4.9 (95 ulasan)</div>
                    <div class="vendor-price">Mulai dari <strong>Rp 8.000.000</strong></div>
                    <button class="btn-vendor" onclick="toggleVendor('Bloom Decoration', 8000000, this)">Pilih Vendor</button>
                </div>
                <div class="vendor-card" data-vendor-id="dek-2">
                    <span class="vendor-card-badge">✓ Dipilih</span>
                    <div class="vendor-thumb">E</div>
                    <h4>Elegan Florist & Decor</h4>
                    <div class="vendor-meta">Yogyakarta · ⭐ 4.7 (120 ulasan)</div>
                    <div class="vendor-price">Mulai dari <strong>Rp 6.500.000</strong></div>
                    <button class="btn-vendor" onclick="toggleVendor('Elegan Florist & Decor', 6500000, this)">Pilih Vendor</button>
                </div>
                <div class="vendor-card" data-vendor-id="dek-3">
                    <span class="vendor-card-badge">✓ Dipilih</span>
                    <div class="vendor-thumb">R</div>
                    <h4>Royal Garden Decor</h4>
                    <div class="vendor-meta">Solo · ⭐ 4.8 (88 ulasan)</div>
                    <div class="vendor-price">Mulai dari <strong>Rp 11.000.000</strong></div>
                    <button class="btn-vendor" onclick="toggleVendor('Royal Garden Decor', 11000000, this)">Pilih Vendor</button>
                </div>
            </div>
        </div>

        <!-- CATERING -->
        <div class="vendor-cat-group">
            <div class="vendor-cat-title">Catering</div>
            <div class="vendor-cat-sub">Hidangan & layanan katering</div>
            <div class="vendor-grid">
                <div class="vendor-card" data-vendor-id="cat-1">
                    <span class="vendor-card-badge">✓ Dipilih</span>
                    <div class="vendor-thumb">N</div>
                    <h4>Nusantara Catering</h4>
                    <div class="vendor-meta">Yogyakarta · ⭐ 4.8 (260 ulasan)</div>
                    <div class="vendor-price">Mulai dari <strong>Rp 9.500.000</strong></div>
                    <button class="btn-vendor" onclick="toggleVendor('Nusantara Catering', 9500000, this)">Pilih Vendor</button>
                </div>
                <div class="vendor-card" data-vendor-id="cat-2">
                    <span class="vendor-card-badge">✓ Dipilih</span>
                    <div class="vendor-thumb">S</div>
                    <h4>Sajian Prima Catering</h4>
                    <div class="vendor-meta">Yogyakarta · ⭐ 4.7 (175 ulasan)</div>
                    <div class="vendor-price">Mulai dari <strong>Rp 7.800.000</strong></div>
                    <button class="btn-vendor" onclick="toggleVendor('Sajian Prima Catering', 7800000, this)">Pilih Vendor</button>
                </div>
                <div class="vendor-card" data-vendor-id="cat-3">
                    <span class="vendor-card-badge">✓ Dipilih</span>
                    <div class="vendor-thumb">D</div>
                    <h4>Dapur Bahagia</h4>
                    <div class="vendor-meta">Solo · ⭐ 4.9 (140 ulasan)</div>
                    <div class="vendor-price">Mulai dari <strong>Rp 12.000.000</strong></div>
                    <button class="btn-vendor" onclick="toggleVendor('Dapur Bahagia', 12000000, this)">Pilih Vendor</button>
                </div>
            </div>
        </div>

        <!-- DOKUMENTASI -->
        <div class="vendor-cat-group">
            <div class="vendor-cat-title">Dokumentasi</div>
            <div class="vendor-cat-sub">Fotografi & videografi pernikahan</div>
            <div class="vendor-grid">
                <div class="vendor-card" data-vendor-id="dok-1">
                    <span class="vendor-card-badge">✓ Dipilih</span>
                    <div class="vendor-thumb">F</div>
                    <h4>Frame & Frame Studio</h4>
                    <div class="vendor-meta">Yogyakarta · ⭐ 4.9 (310 ulasan)</div>
                    <div class="vendor-price">Mulai dari <strong>Rp 10.500.000</strong></div>
                    <button class="btn-vendor" onclick="toggleVendor('Frame & Frame Studio', 10500000, this)">Pilih Vendor</button>
                </div>
                <div class="vendor-card" data-vendor-id="dok-2">
                    <span class="vendor-card-badge">✓ Dipilih</span>
                    <div class="vendor-thumb">C</div>
                    <h4>Cinematic Vows</h4>
                    <div class="vendor-meta">Yogyakarta · ⭐ 4.8 (190 ulasan)</div>
                    <div class="vendor-price">Mulai dari <strong>Rp 13.000.000</strong></div>
                    <button class="btn-vendor" onclick="toggleVendor('Cinematic Vows', 13000000, this)">Pilih Vendor</button>
                </div>
                <div class="vendor-card" data-vendor-id="dok-3">
                    <span class="vendor-card-badge">✓ Dipilih</span>
                    <div class="vendor-thumb">M</div>
                    <h4>Momentum Photography</h4>
                    <div class="vendor-meta">Solo · ⭐ 4.7 (165 ulasan)</div>
                    <div class="vendor-price">Mulai dari <strong>Rp 8.500.000</strong></div>
                    <button class="btn-vendor" onclick="toggleVendor('Momentum Photography', 8500000, this)">Pilih Vendor</button>
                </div>
            </div>
        </div>

        <!-- Tombol Bawah Halaman -->
        <div style="text-align: center; margin-top: 3rem; margin-bottom: 2rem;">
            <a href="{{ route('paket') }}#reservasiWrap" class="btn-primary" style="display: inline-block; text-decoration: none; padding: 0.85rem 2.5rem; font-family: var(--sans); letter-spacing: 1px;">
                Lanjutkan Pemesanan &amp; Isi Form →
            </a>
        </div>

    </div>
</section>
@endsection