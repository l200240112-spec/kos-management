<?php

namespace Database\Factories;

use App\Enums\StatusPembayaran;
use App\Models\Kamar;
use App\Models\Pembayaran;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pembayaran>
 */
class PembayaranFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kamar_id' => Kamar::factory(),
            'penghuni_id' => null,
            'nama_pengirim' => fake()->name(),
            'bukti_bayar' => 'bukti-bayar/'.now()->year.'/contoh.jpg',
            'status' => StatusPembayaran::MenungguValidasi,
            'periode_bulan' => now()->month,
            'periode_tahun' => now()->year,
            'nominal' => fake()->numberBetween(500000, 1500000),
            'divalidasi_pada' => null,
        ];
    }

    public function lunas(): static
    {
        return $this->state(fn () => [
            'status' => StatusPembayaran::Lunas,
            'divalidasi_pada' => now(),
        ]);
    }
}
