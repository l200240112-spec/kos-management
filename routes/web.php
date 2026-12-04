<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenghuniController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::resource('kamar', KamarController::class);
    Route::resource('penghuni', PenghuniController::class);
});

Route::get('/', function () {
    return view('welcome');
});
