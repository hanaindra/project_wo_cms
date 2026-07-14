<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. TABEL USERS (Untuk Login Pelanggan & Admin)
        Schema::create('wedding_users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('pelanggan'); // 'admin' atau 'pelanggan'
            $table->rememberToken();
            $table->timestamps();
        });

        // 2. TABEL CATEGORIES (Kategori Blog)
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        // 3. TABEL ARTICLES (Data Blog Inspirasi)
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('title');
            $table->text('content');
            $table->string('image')->nullable();
            $table->integer('is_published')->default(1); // 1 = aktif, 0 = draft
            $table->timestamps();
        });

        // 4. TABEL PACKAGES (Paket Dasar: Silver, Gold, Premium)
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->decimal('price', 12, 2);
            $table->integer('is_published')->default(1);
            $table->timestamps();
        });

        // 5. TABEL BOOKINGS (Transaksi Utama)
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('wedding_users')->onDelete('cascade');
            $table->string('invoice_number')->unique();
            $table->string('nama_pria');
            $table->string('nama_wanita');
            $table->date('tanggal_acara');
            $table->integer('jumlah_tamu');
            $table->string('lokasi_acara');
            $table->string('package_name'); // Menyimpan nama paket saat dipesan
            $table->decimal('total_harga', 12, 2);
            $table->string('payment_mode'); // 'dp' atau 'lunas'
            $table->string('bukti_transfer')->nullable();
            $table->string('status_pembayaran')->default('Pending'); // 'Pending', 'Menunggu Konfirmasi', 'Lunas'
            $table->timestamps();
        });

        // 6. TABEL BOOKING_VENDORS (Detail Nama Vendor Asli yang Dipilih)
        Schema::create('booking_vendors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->string('vendor_name');
            $table->string('vendor_category');
            $table->decimal('vendor_price', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_vendors');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('packages');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('wedding_users');
    }
};