<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BayarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PenghuniController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/bayar', [BayarController::class, 'create'])->name('bayar.create');
Route::post('/bayar', [BayarController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('bayar.store');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('kamar', KamarController::class);
    Route::resource('penghuni', PenghuniController::class);

    Route::patch('/pembayaran/{pembayaran}/status', [PembayaranController::class, 'status'])->name('pembayaran.status');
    Route::get('/pembayaran/{pembayaran}/bukti', [PembayaranController::class, 'bukti'])->name('pembayaran.bukti');
    Route::resource('pembayaran', PembayaranController::class);
});
