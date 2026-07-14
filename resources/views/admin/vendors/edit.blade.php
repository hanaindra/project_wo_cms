<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Data Vendor</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light py-5">
    <div class="container" style="max-width: 650px;">
        <div class="card p-4 shadow-sm border-0 bg-white">
            <h4 class="fw-bold mb-4">Form Edit Data Vendor</h4>

            @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @php
            // Memastikan data terbaca dengan aman dari driver Oracle
            $id = data_get($vendor, 'ID') ?? data_get($vendor, 'id');
            $nama = data_get($vendor, 'NAMA_VENDOR') ?? data_get($vendor, 'nama_vendor') ?? '';
            $layanan = data_get($vendor, 'JENIS_LAYANAN') ?? data_get($vendor, 'jenis_layanan') ?? '';
            $harga = data_get($vendor, 'HARGA') ?? data_get($vendor, 'harga') ?? 0;
            $alamat = data_get($vendor, 'ALAMAT') ?? data_get($vendor, 'alamat') ?? '';
            $deskripsi = data_get($vendor, 'DESKRIPSI') ?? data_get($vendor, 'deskripsi') ?? '';
            @endphp

            <form action="{{ route('admin.vendors.update', $id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Vendor</label>
                    <input type="text" name="nama_vendor" class="form-control" value="{{ $nama }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jenis Layanan</label>
                    <select name="jenis_layanan" class="form-select" required>
                        <option value="Make Up Artist" {{ $layanan == 'Make Up Artist' ? 'selected' : '' }}>Make Up Artist</option>
                        <option value="Dekorasi" {{ $layanan == 'Dekorasi' ? 'selected' : '' }}>Dekorasi</option>
                        <option value="Catering" {{ $layanan == 'Catering' ? 'selected' : '' }}>Catering</option>
                        <option value="Dokumentasi" {{ $layanan == 'Dokumentasi' ? 'selected' : '' }}>Dokumentasi</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="{{ $harga }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat Vendor</label>
                    <input type="text" name="alamat" class="form-control" value="{{ $alamat }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi Layanan</label>
                    <textarea name="deskripsi" class="form-control" rows="3">{{ $deskripsi }}</textarea>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary flex-grow-1">🔄 Perbarui Data</button>
                    <a href="{{ route('admin.vendors.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>