<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Seraphina WO</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f6f9;
            color: #333;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            background-color: #2c3e50;
            min-height: 100vh;
            color: white;
        }

        .sidebar a {
            color: #ecf0f1;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #34495e;
            color: #fff;
            border-left: 4px solid #cbb2ae;
        }

        .card-dash {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .table-admin th {
            background-color: #34495e;
            color: white;
            font-weight: 500;
        }

        .badge-pending {
            background-color: #ffeeba;
            color: #856404;
        }

        .badge-paid {
            background-color: #b8daff;
            color: #004085;
        }

        .badge-confirmed {
            background-color: #d4edda;
            color: #155724;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">
            <!-- SIDEBAR ADMIN -->
            <div class="col-md-2 sidebar p-0">
                <div class="px-4 py-4 border-bottom border-secondary">
                    <h5 class="mb-0 text-center fw-bold" style="color: #cbb2ae;">Seraphina WO</h5>
                    <small class="text-muted d-block text-center mt-1">Panel Manajemen</small>
                </div>
                <div class="py-3">
                    <a href="{{ route('admin.dashboard') }}">📊 Monitoring Booking</a>

                    <a href="{{ route('admin.vendors.index') }}">💐 Kelola Master Vendor</a>

                    <a href="/paket">🌐 Lihat Halaman Web</a>
                </div>
            </div>

            <!-- MAIN CONTENT -->
            <div class="col-md-10 py-4 px-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-dark">Daftar Reservasi Global</h2>
                        <p class="text-muted mb-0">Halaman internal manajemen untuk memvalidasi pembayaran dan mengelola transaksi di Oracle Database.</p>
                    </div>
                </div>

                @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                <div class="alert alert-danger border-0 shadow-sm mb-4">{{ session('error') }}</div>
                @endif

                <div class="card card-dash p-4 bg-white">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle table-admin">
                            <thead>
                                <tr class="text-center">
                                    <th>Invoice</th>
                                    <th>Nama Pengantin</th>
                                    <th>Tanggal Acara</th>
                                    <th>Paket</th>
                                    <th>Total Harga</th>
                                    <th>Status</th>
                                    <th>Bukti Transfer</th>
                                    <th>Tindakan Operasional</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($allBookings as $row)
                                @php
                                $invoice = $row->INVOICE_NUMBER ?? $row['INVOICE_NUMBER'] ?? $row['invoice_number'] ?? '-';
                                $namaPria = $row->NAMA_PRIA ?? $row['NAMA_PRIA'] ?? $row['nama_pria'] ?? '';
                                $namaWanita = $row->NAMA_WANITA ?? $row['NAMA_WANITA'] ?? $row['nama_wanita'] ?? '';
                                $tanggal = $row->TANGGAL_ACARA ?? $row['TANGGAL_ACARA'] ?? $row['tanggal_acara'] ?? null;
                                $paket = $row->PACKAGE_NAME ?? $row['PACKAGE_NAME'] ?? $row['package_name'] ?? '-';
                                $harga = $row->TOTAL_HARGA ?? $row['TOTAL_HARGA'] ?? $row['total_harga'] ?? 0;
                                $status = strtolower($row->STATUS_PEMBAYARAN ?? $row['STATUS_PEMBAYARAN'] ?? $row['status_pembayaran'] ?? 'pending');
                                $bukti = $row->BUKTI_TRANSFER ?? $row['BUKTI_TRANSFER'] ?? $row['bukti_transfer'] ?? null;
                                $idOracle = $row->ID ?? $row['ID'] ?? $row->id ?? $row['id'];
                                @endphp
                                <tr>
                                    <td class="fw-bold text-center text-secondary">{{ $invoice }}</td>
                                    <td>{{ $namaPria }} & {{ $namaWanita }}</td>
                                    <td class="text-center">{{ $tanggal ? date('d M Y', strtotime($tanggal)) : '-' }}</td>
                                    <td class="text-center"><span class="badge bg-secondary">{{ $paket }}</span></td>
                                    <td class="fw-semibold text-end">Rp {{ number_format($harga, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        @if($status == 'confirmed')
                                        <span class="badge badge-confirmed px-3 py-2">Confirmed</span>
                                        @elseif($status == 'paid')
                                        <span class="badge badge-paid px-3 py-2">Paid (Check Struk)</span>
                                        @else
                                        <span class="badge badge-pending px-3 py-2">Pending</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($bukti)
                                        <a href="{{ asset('uploads/bukti_transfer/' . $bukti) }}" target="_blank" class="btn btn-outline-success btn-sm px-2 py-1">
                                            👁️ Lihat Struk
                                        </a>
                                        @else
                                        <span class="text-muted small">Belum Ada File</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            @if($status != 'confirmed')
                                            <form action="{{ route('admin.konfirmasi', $idOracle) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-success btn-sm px-3 rounded-pill">
                                                    ✅ Setujui
                                                </button>
                                            </form>
                                            @endif

                                            <form action="{{ route('admin.destroy', $idOracle) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini secara permanen dari Oracle?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm px-3 rounded-pill">
                                                    🗑️ Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">
                                        📭 Belum ada data pemesanan masuk di database.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>