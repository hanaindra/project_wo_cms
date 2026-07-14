<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    // Arahkan ke nama tabel baru di Oracle
    protected $table = 'WEDDING_VENDORS';

    protected $primaryKey = 'ID';

    // Matikan timestamps karena kita tidak memakai kolom created_at/updated_at
    public $timestamps = false;

    // Daftarkan kolom dengan HURUF KAPITAL sesuai Oracle
    protected $fillable = [
        'NAMA_VENDOR',
        'JENIS_LAYANAN',
        'HARGA',
        'ALAMAT',
        'DESKRIPSI'
    ];
}
