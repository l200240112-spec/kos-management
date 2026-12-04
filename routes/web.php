<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PembayaranPublikController;
use App\Http\Controllers\PenghuniController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::get('/bayar', [PembayaranPublikController::class, 'create'])->name('bayar.create');
Route::post('/bayar', [PembayaranPublikController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('bayar.store');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::resource('kamar', KamarController::class);
    Route::resource('penghuni', PenghuniController::class);

    Route::get('/pembayaran/{pembayaran}/bukti', [PembayaranController::class, 'bukti'])->name('pembayaran.bukti');
    Route::patch('/pembayaran/{pembayaran}/validasi', [PembayaranController::class, 'validasi'])->name('pembayaran.validasi');
    Route::resource('pembayaran', PembayaranController::class)->except('show');
});

Route::get('/', function () {
    return view('welcome');
});
