<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PembayaranPublikController;
use App\Http\Controllers\PenghuniController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/bayar', [PembayaranPublikController::class, 'create'])->name('bayar.create');
Route::post('/bayar', [PembayaranPublikController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('bayar.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('kamar', KamarController::class)->only(['index', 'show', 'edit', 'update']);
    Route::resource('penghuni', PenghuniController::class);

    Route::patch('/pembayaran/{pembayaran}/status', [PembayaranController::class, 'status'])->name('pembayaran.status');
    Route::get('/pembayaran/{pembayaran}/bukti', [PembayaranController::class, 'bukti'])->name('pembayaran.bukti');
    Route::resource('pembayaran', PembayaranController::class)->only(['index', 'show', 'destroy']);
});
