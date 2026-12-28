<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    // Mendaftarkan layanan aplikasi yang dibutuhkan container.
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    // Menjalankan bootstrap layanan aplikasi saat start.
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
