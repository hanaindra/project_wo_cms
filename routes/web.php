<?php

use App\Models\Vendor;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\AdminBookingController;

Route::get('/', function () {
    return view('public.beranda');
})->name('beranda');
Route::get('/tentang', function () {
    return view('public.tentang');
})->name('tentang');
Route::get('/layanan', function () {
    return view('public.layanan');
})->name('layanan');
Route::get('/portofolio', function () {
    return view('public.portofolio');
})->name('portofolio');
Route::get('/blog', function () {
    return view('public.blog');
})->name('blog');
Route::get('/kontak', function () {
    return view('public.kontak');
})->name('kontak');

Route::get('/paket', function () {
    return view('public.paket');
})->name('paket');
Route::get('/vendor', function () {
    $allVendors = App\Models\Vendor::all();
    return view('public.vendor', compact('allVendors'));
})->name('vendor');



Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});


Route::middleware('auth')->group(function () {
    Route::post('/booking/proses', [BookingController::class, 'proses'])->name('booking.proses');
    Route::post('/booking/upload-bukti', [App\Http\Controllers\BookingController::class, 'uploadBukti'])->name('booking.uploadBukti');
    Route::get('/booking/riwayat', [BookingController::class, 'riwayat'])->name('booking.riwayat');
    Route::delete('/booking/batal/{id}', [BookingController::class, 'batal'])->name('booking.batal');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'isAdmin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminBookingController::class, 'index'])->name('admin.dashboard');
    Route::put('/booking/konfirmasi/{id}', [App\Http\Controllers\Admin\AdminBookingController::class, 'konfirmasi'])->name('admin.konfirmasi');
    Route::delete('/booking/hapus/{id}', [App\Http\Controllers\Admin\AdminBookingController::class, 'destroy'])->name('admin.destroy');
    Route::get('/vendors', [App\Http\Controllers\Admin\AdminVendorController::class, 'index'])->name('admin.vendors.index');
    Route::get('/vendors/create', [App\Http\Controllers\Admin\AdminVendorController::class, 'create'])->name('admin.vendors.create');
    Route::post('/vendors', [App\Http\Controllers\Admin\AdminVendorController::class, 'store'])->name('admin.vendors.store');
    Route::get('/vendors/{id}/edit', [App\Http\Controllers\Admin\AdminVendorController::class, 'edit'])->name('admin.vendors.edit');
    Route::put('/vendors/{id}', [App\Http\Controllers\Admin\AdminVendorController::class, 'update'])->name('admin.vendors.update');
    Route::delete('/vendors/{id}', [App\Http\Controllers\Admin\AdminVendorController::class, 'destroy'])->name('admin.vendors.destroy');
});
