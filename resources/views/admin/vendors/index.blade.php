<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola Vendor - Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold">Manajemen Data Vendor</h2>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-secondary">⬅️ Kembali ke Dashboard</a>
            </div>
            <a href="{{ route('admin.vendors.create') }}" class="btn btn-primary">➕ Tambah Vendor Baru</a>
        </div>

        @if(session('success'))
        <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
        @endif

        <div class="card p-4 shadow-sm border-0 bg-white">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama Vendor</th>
                        <th>Layanan</th>
                        <th>Harga</th>
                        <th>Alamat</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <div class="row">
                    @forelse($vendors as $item)
                    @php
                    // Mengantisipasi apakah data dikembalikan sebagai Object atau Array oleh driver Oracle
                    $id = data_get($item, 'ID') ?? data_get($item, 'id');
                    $namaVendor = data_get($item, 'NAMA_VENDOR') ?? data_get($item, 'nama_vendor') ?? '-';
                    $layanan = data_get($item, 'JENIS_LAYANAN') ?? data_get($item, 'jenis_layanan') ?? '-';
                    $hargaVendor = data_get($item, 'HARGA') ?? data_get($item, 'harga') ?? 0;
                    $alamatVendor = data_get($item, 'ALAMAT') ?? data_get($item, 'alamat') ?? '-';
                    @endphp
                    <tr>
                        <td>{{ $id }}</td>
                        <td class="fw-bold text-dark">{{ $namaVendor }}</td>
                        <td><span class="badge bg-info text-dark">{{ $layanan }}</span></td>
                        <td class="fw-semibold text-danger">Rp {{ number_format((float)$hargaVendor, 0, ',', '.') }}</td>
                        <td class="text-muted small">{{ $alamatVendor }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.vendors.edit', $id) }}" class="btn btn-warning btn-sm px-3 rounded-pill">✏️ Edit</a>
                            <form action="{{ route('admin.vendors.destroy', $id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus vendor ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm px-3 rounded-pill">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">📭 Belum ada data vendor rekanan.</td>
                    </tr>
                    @endforelse
                </div>
            </table>
        </div>
    </div>
</body>

</html>