<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Vendor Baru</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light py-5">
    <div class="container" style="max-width: 650px;">
        <div class="card p-4 shadow-sm border-0">
            <h4 class="fw-bold mb-4">Form Tambah Vendor Baru</h4>

            @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('admin.vendors.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Vendor</label>
                    <input type="text" name="nama_vendor" class="form-control" placeholder="Contoh: Mawar Beauty Studio" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Jenis Layanan</label>
                    <select name="jenis_layanan" class="form-select" required>
                        <option value="Make Up Artist">Make Up Artist</option>
                        <option value="Dekorasi">Dekorasi</option>
                        <option value="Catering">Catering</option>
                        <option value="Dokumentasi">Dokumentasi</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" placeholder="Contoh: 3500000" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat Vendor</label>
                    <input type="text" name="alamat" class="form-control" placeholder="Contoh: Jl. Magelang No. 12, Sleman">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi Layanan</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Masukkan deskripsi detail mengenai paket layanan vendor..."></textarea>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success flex-grow-1">💾 Simpan Data ke Oracle</button>
                    <a href="{{ route('admin.vendors.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>