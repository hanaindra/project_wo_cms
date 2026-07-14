<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemesanan - Seraphina Wedding</title>
    <!-- Hubungkan dengan Bootstrap bawaan proyekmu -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #fdfbf7;
            color: #4a3e3d;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar-brand {
            font-weight: bold;
            color: #cbb2ae !important;
        }

        .card-invoice {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            background: white;
        }

        .table-custom th {
            background-color: #f5ede8;
            color: #7a6361;
            font-weight: 600;
        }

        .badge-pending {
            background-color: #ffeeba;
            color: #856404;
        }

        .badge-paid {
            background-color: #d4edda;
            color: #155724;
        }

        .btn-batal {
            background-color: #d9534f;
            color: white;
            border: none;
            transition: 0.2s;
        }

        .btn-batal:hover {
            background-color: #c9302c;
            color: white;
        }

        .btn-kembali {
            border: 1px solid #cbb2ae;
            color: #8c6b64;
        }

        .btn-kembali:hover {
            background-color: #f5ede8;
            color: #8c6b64;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3">
        <div class="container">
            <a class="navbar-brand" href="/">Seraphina Wedding</a>
            <a href="/paket" class="btn btn-kembali btn-sm">← Kembali ke Paket</a>
        </div>
    </nav>

    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 style="color: #614c4a; font-weight: 700;">Riwayat Pemesanan Anda</h2>
                <p class="text-muted mb-0">Kelola dan pantau seluruh status reservasi pernikahan Anda yang tersimpan di Oracle Database.</p>
            </div>
        </div>

        <!-- Tampilkan Notifikasi Sukses/Gagal -->
        @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm mb-4">{{ session('error') }}</div>
        @endif

        <div class="card card-invoice p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle table-custom">
                    <thead>
                        <tr class="text-center">
                            <th>No Invoice</th>
                            <th>Nama Pengantin</th>
                            <th>Tanggal Acara</th>
                            <th>Paket</th>
                            <th>Total Harga</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Bukti Fisik</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayatBooking as $row)
                        @php
                        // Mengamankan pembacaan properti baik dalam bentuk objek maupun array kapital dari Oracle
                        $invoice = $row->INVOICE_NUMBER ?? $row['INVOICE_NUMBER'] ?? $row['invoice_number'] ?? '-';
                        $namaPria = $row->NAMA_PRIA ?? $row['NAMA_PRIA'] ?? $row['nama_pria'] ?? '';
                        $namaWanita = $row->NAMA_WANITA ?? $row['NAMA_WANITA'] ?? $row['nama_wanita'] ?? '';
                        $tanggal = $row->TANGGAL_ACARA ?? $row['TANGGAL_ACARA'] ?? $row['tanggal_acara'] ?? null;
                        $paket = $row->PACKAGE_NAME ?? $row['PACKAGE_NAME'] ?? $row['package_name'] ?? '-';
                        $harga = $row->TOTAL_HARGA ?? $row['TOTAL_HARGA'] ?? $row['total_harga'] ?? 0;
                        $metode = $row->PAYMENT_MODE ?? $row['PAYMENT_MODE'] ?? $row['payment_mode'] ?? '-';
                        $status = $row->STATUS_PEMBAYARAN ?? $row['STATUS_PEMBAYARAN'] ?? $row['status_pembayaran'] ?? 'Pending';
                        $bukti = $row->BUKTI_TRANSFER ?? $row['BUKTI_TRANSFER'] ?? $row['bukti_transfer'] ?? null;
                        $idOracle = $row->ID ?? $row['ID'] ?? $row->id ?? $row['id'];
                        @endphp
                        <tr>
                            <td class="fw-bold text-center text-secondary" style="font-size: 0.9rem;">{{ $invoice }}</td>
                            <td>{{ $namaPria }} & {{ $namaWanita }}</td>
                            <td class="text-center">{{ $tanggal ? date('d M Y', strtotime($tanggal)) : '-' }}</td>
                            <td class="text-center"><span class="badge bg-secondary">{{ $paket }}</span></td>
                            <td class="fw-semibold text-end">Rp {{ number_format($harga, 0, ',', '.') }}</td>
                            <td class="text-center text-uppercase" style="font-size: 0.85rem;">{{ $metode }}</td>
                            <td class="text-center">
                                @if(strtolower($status) == 'paid')
                                <span class="badge badge-paid px-3 py-2">Paid</span>
                                @else
                                <span class="badge badge-pending px-3 py-2">Pending</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($bukti)
                                <a href="{{ asset('uploads/bukti_transfer/' . $bukti) }}" target="_blank" class="btn btn-link btn-sm p-0 text-decoration-none text-success">🖼️ Lihat File</a>
                                @else
                                <span class="text-muted small">Belum Upload</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <form action="/booking/batal/{{ $idOracle }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan dan menghapus pesanan ini secara permanen dari database Oracle?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-batal btn-sm px-3 rounded-pill">
                                        🗑️ Batalkan
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5">
                                📭 Belum ada riwayat transaksi pemesanan yang terdata.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer class="text-center py-4 text-muted mt-5" style="font-size: 0.85rem;">
        &copy; {{ date('Y') }} Seraphina Wedding Organizer. Universitas Mercu Buana Yogyakarta.
    </footer>

</body>

</html>