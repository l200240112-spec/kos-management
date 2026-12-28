<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PembayaranPublikController;
use App\Http\Controllers\PenghuniController;
use Illuminate\Support\Facades\Route;

// Halaman landing bawaan Laravel.
Route::get('/', function () {
    return view('welcome');
});

// Form publik kirim bukti pembayaran.
Route::get('/bayar', [PembayaranPublikController::class, 'create'])->name('bayar.create');
// Simpan bukti bayar publik dengan batas 5 percobaan per menit.
Route::post('/bayar', [PembayaranPublikController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('bayar.store');

// Route autentikasi untuk tamu yang belum login.
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

// Logout admin yang sedang login.
Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Route area admin yang wajib login.
Route::middleware('auth')->group(function () {
    // Dashboard admin berisi ringkasan data kos.
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    // Kelola data kamar tanpa fitur tambah dan hapus.
    Route::resource('kamar', KamarController::class)->only(['index', 'show', 'edit', 'update']);
    // Kelola data penghuni secara lengkap.
    Route::resource('penghuni', PenghuniController::class);

    // Ubah status pembayaran menjadi lunas atau belum lunas.
    Route::patch('/pembayaran/{pembayaran}/status', [PembayaranController::class, 'status'])->name('pembayaran.status');
    // Tampilkan file bukti pembayaran dari storage privat.
    Route::get('/pembayaran/{pembayaran}/bukti', [PembayaranController::class, 'bukti'])->name('pembayaran.bukti');
    // Kelola daftar pembayaran: lihat daftar, detail, dan hapus.
    Route::resource('pembayaran', PembayaranController::class)->only(['index', 'show', 'destroy']);
});
