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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nama_pria');
            $table->string('nama_wanita');
            $table->date('tanggal_acara');
            $table->integer('jumlah_tamu');
            $table->string('lokasi_acara');
            $table->string('paket_pilihan');
            $table->text('vendor_tambahan')->nullable(); // Untuk menyimpan list vendor (format JSON/text)
            $table->string('metode_pembayaran');
            $table->decimal('total_harga', 12, 2);
            $table->string('status_pesanan')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
