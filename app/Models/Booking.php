<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'BOOKINGS';

    protected $fillable = [
        'USER_ID',
        'INVOICE_NUMBER', 
        'NAMA_PRIA',
        'NAMA_WANITA',
        'TANGGAL_ACARA',
        'JUMLAH_TAMU',
        'LOKASI_ACARA',
        'PACKAGE_NAME',   
        'TOTAL_HARGA',
        'PAYMENT_MODE',      
        'BUKTI_TRANSFER',
        'STATUS_PEMBAYARAN'  
    ];
}
