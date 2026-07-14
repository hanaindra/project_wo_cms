@extends('layouts.app')

@section('content')
<section id="paket" class="active">
    <div class="page-header">
        <div class="tag">Paket Harga</div>
        <h2>Pilih Paket yang <em>Paling Sesuai</em></h2>
        <p>Investasi terbaik untuk hari paling istimewa dalam hidup Anda. Semua paket dapat dikustomisasi sesuai kebutuhan.</p>
    </div>
    <div class="section-inner">
        <div class="paket-grid">
            <div class="paket-card" data-paket="Silver">
                <div class="paket-name">Silver</div>
                <div class="paket-price"><sub>Mulai </sub>15 Juta</div>
                <p class="paket-desc">Paket dasar yang mencakup kebutuhan essensial pernikahan Anda dengan kualitas terjamin.</p>
                <ul class="paket-features">
                    <li>Koordinator 1 hari</li>
                    <li>Dekorasi standar</li>
                    <li>Katering 100 pax</li>
                    <li>Foto (4 jam)</li>
                    <li>MC profesional</li>
                    <li>Undangan digital</li>
                </ul>
                <button class="btn-outline" style="width:100%" onclick="pilihPaket('Silver', 15000000, this); window.scrollTo({top: document.getElementById('reservasiWrap').offsetTop, behavior: 'smooth'});">Pesan Paket Ini</button>
            </div>
            <div class="paket-card featured" data-paket="Gold">
                <div class="paket-badge">Paling Populer</div>
                <div class="paket-name">Gold</div>
                <div class="paket-price"><sub>Mulai </sub>30 Juta</div>
                <p class="paket-desc">Paket komprehensif dengan layanan premium untuk pernikahan yang tak terlupakan.</p>
                <ul class="paket-features">
                    <li>Koordinator 2 hari</li>
                    <li>Dekorasi premium + floral</li>
                    <li>Katering 200 pax</li>
                    <li>Foto & video (8 jam)</li>
                    <li>MC bilingual</li>
                    <li>Undangan cetak + digital</li>
                    <li>Live band 3 jam</li>
                    <li>Photo booth</li>
                </ul>
                <button class="btn-primary" style="width:100%" onclick="pilihPaket('Gold', 30000000, this); window.scrollTo({top: document.getElementById('reservasiWrap').offsetTop, behavior: 'smooth'});">Pesan Paket Ini</button>
            </div>
            <div class="paket-card" data-paket="Premium">
                <div class="paket-name">Premium</div>
                <div class="paket-price"><sub>Mulai </sub>60 Juta</div>
                <p class="paket-desc">Pengalaman pernikahan mewah dengan layanan penuh dan personalisasi tak terbatas.</p>
                <ul class="paket-features">
                    <li>Full coordination 3 hari</li>
                    <li>Dekorasi mewah + impor</li>
                    <li>Katering 500 pax</li>
                    <li>Foto & video sinematik</li>
                    <li>Drone aerial</li>
                    <li>Same-day edit</li>
                    <li>Live band full night</li>
                    <li>Souvenir custom</li>
                    <li>Honeymoon planning</li>
                </ul>
                <button class="btn-outline" style="width:100%" onclick="pilihPaket('Premium', 60000000, this); window.scrollTo({top: document.getElementById('reservasiWrap').offsetTop, behavior: 'smooth'});">Pesan Paket Ini</button>
            </div>
        </div>
        <p style="text-align:center; margin-top: 2.5rem; color: var(--text-muted); font-size: 13px;">
            * Harga belum termasuk venue. Semua paket dapat dikustomisasi. Hubungi kami untuk penawaran khusus.
        </p>
        <div style="background: var(--cream); border: 1px solid var(--border); padding: 2.5rem; margin-top: 4rem; text-align: center;">
            <h3 style="font-family: var(--serif); font-size: 28px; color: var(--rose-deep); margin-bottom: .75rem;">Tidak Menemukan yang Sesuai?</h3>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Kami juga menawarkan paket custom yang dirancang khusus sesuai kebutuhan dan anggaran Anda.</p>
            <button class="btn-primary" onclick="showSection('kontak')">Konsultasi Gratis</button>
        </div>
    </div>

    <!-- ============== RESERVASI & TRANSAKSI (DINAMIS) ============== -->
    <div class="reservasi-wrap" id="reservasiWrap" style="display: block !important;">
        <div class="reservasi-inner">
            <div style="text-align:center; margin-bottom: 3rem;">
                <div class="section-sub">Langkah Selanjutnya</div>
                <h2 class="section-title">Form <em>Reservasi</em> &amp; Transaksi</h2>
                <div class="divider" style="margin-left:auto;margin-right:auto;"></div>
            </div>

            <div class="reservasi-grid">
                <!-- RINGKASAN PILIHAN -->
                <div class="ringkasan-box">
                    <h3>Ringkasan Pilihan</h3>
                    <div id="ringkasanContent">
                        <p class="ringkasan-empty">Belum ada paket dipilih.</p>
                    </div>
                </div>

                <!-- FORM RESERVASI -->
                <div class="reservasi-form-box">
                    <h3>Detail Pemesanan</h3>
                    <form id="reservasiForm" onsubmit="return false;">
                        <div class="form-row">
                            <div class="form-group" id="grp-pria">
                                <label>Nama Calon Pengantin Pria</label>
                                <input type="text" id="inp-pria" placeholder="Nama lengkap">
                                <span class="field-error">Mohon isi nama pengantin pria.</span>
                            </div>
                            <div class="form-group" id="grp-wanita">
                                <label>Nama Calon Pengantin Wanita</label>
                                <input type="text" id="inp-wanita" placeholder="Nama lengkap">
                                <span class="field-error">Mohon isi nama pengantin wanita.</span>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group" id="grp-tanggal">
                                <label>Tanggal Acara</label>
                                <input type="date" id="inp-tanggal">
                                <span class="field-error">Mohon pilih tanggal acara.</span>
                            </div>
                            <div class="form-group" id="grp-tamu">
                                <label>Jumlah Tamu</label>
                                <input type="number" id="inp-tamu" placeholder="Contoh: 250" min="1">
                                <span class="field-error">Mohon isi jumlah tamu.</span>
                            </div>
                        </div>
                        <div class="form-group" id="grp-lokasi">
                            <label>Lokasi Acara</label>
                            <input type="text" id="inp-lokasi" placeholder="Contoh: Gedung Kesenian, Yogyakarta">
                            <span class="field-error">Mohon isi lokasi acara.</span>
                        </div>

                        <div class="form-group">
                            <label>Pilihan Metode Pembayaran</label>
                            <div class="payment-options">
                                <label class="payment-card active" id="pay-dp" onclick="pilihPembayaran('dp')">
                                    <input type="radio" name="payment" value="dp" checked>
                                    <div class="pay-title">DP 30%</div>
                                    <div class="pay-desc">Bayar sebagian dulu</div>
                                </label>
                                <label class="payment-card" id="pay-lunas" onclick="pilihPembayaran('lunas')">
                                    <input type="radio" name="payment" value="lunas">
                                    <div class="pay-title">Lunas 100%</div>
                                    <div class="pay-desc">Bayar penuh sekarang</div>
                                </label>
                            </div>
                        </div>

                        @auth
                        <!-- Jika sudah login, tombol berfungsi normal untuk memproses pesanan -->
                        <button type="submit" class="btn-primary">Proses Pemesanan Sekarang</button>
                        @else
                        <!-- Jika belum login, tombol otomatis mengarahkan ke halaman login -->
                        <a href="{{ route('login') }}" class="btn-primary" style="display: block; text-align: center; text-decoration: none;">
                            Login Terlebih Dahulu untuk Memesan
                        </a>
                        @endauth
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ============== MODAL INVOICE / NOTIFIKASI SUKSES ============== -->
<div class="modal-overlay" id="modalOverlay">
    <div class="modal-box">
        <button class="modal-close" onclick="tutupModal()">✕</button>
        <div class="modal-head">
            <div class="check">✓</div>
            <h3>Pesanan Berhasil Dibuat!</h3>
            <p>Terima kasih, pesanan Anda sedang kami proses.</p>
        </div>
        <div class="modal-body">
            <p class="modal-order-id">No. Pesanan: <b id="modalOrderId">SRPH-000000</b></p>
            <div class="invoice-row"><span class="label">Atas Nama</span><span class="value" id="modalNama">-</span></div>
            <div class="invoice-row"><span class="label">Tanggal Acara</span><span class="value" id="modalTanggal">-</span></div>
            <div class="invoice-row"><span class="label">Paket</span><span class="value" id="modalPaket">-</span></div>
            <div class="invoice-row"><span class="label">Vendor Dipilih</span><span class="value" id="modalVendorCount">-</span></div>
            <div class="invoice-row"><span class="label">Metode Bayar</span><span class="value" id="modalMetode">-</span></div>
            <div class="invoice-total-row">
                <span class="label" id="modalBayarLabel">Total Dibayar (DP 30%)</span>
                <span class="value" id="modalBayarNominal">Rp 0</span>
            </div>

            <div class="rekening-box">
                <div class="bank">Transfer Bank BCA (Simulasi)</div>
                <div class="norek">8810 9920 1234</div>
                <div class="an">a.n. PT Seraphina Wedding Indonesia</div>
            </div>

            <p class="modal-instruksi">
                <strong>Instruksi pembayaran:</strong> Silakan lakukan transfer sesuai nominal di atas ke nomor rekening simulasi tersebut, lalu unggah bukti transfer Anda di bawah ini. Tim kami akan mengonfirmasi pesanan Anda dalam 1×24 jam kerja.
            </p>

            <!-- Pastikan pembungkus ini yang kamu pakai untuk menggantikan tombol lama -->
            <div class="upload-area" style="border: 1px dashed #cbb2ae; padding: 15px; text-align: center; border-radius: 5px; margin-bottom: 20px;">

                <!-- Input file asli yang tersembunyi -->
                <input type="file" id="inputBuktiTransfer" accept="image/*" style="display: none;">

                <!-- Label yang bertindak sebagai tombol klik -->
                <label for="inputBuktiTransfer" id="labelBuktiTransfer" style="cursor: pointer; display: block; margin: 0; color: #8c6b64; font-weight: 500;">
                    🔗 Klik untuk unggah bukti transfer
                </label>

                <!-- Tempat menampilkan pratinjau gambar setelah dipilih -->
                <div class="mt-2">
                    <img id="previewBukti" src="" alt="Preview Bukti" style="display: none; max-width: 100%; max-height: 150px; border-radius: 5px; border: 1px solid #cbb2ae;">
                </div>
            </div>

            <button class="btn-primary" style="width:100%" onclick="tutupModal()">Selesai</button>
        </div>
    </div>
</div>
@endsection