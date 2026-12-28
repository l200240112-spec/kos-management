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
    // Mendefinisikan data palsu dasar untuk model pembayaran.
    public function definition(): array
    {
        return [
            'kamar_id' => Kamar::factory(),
            'penghuni_id' => null,
            'nama_pengirim' => fake()->name(),
            'bukti_bayar' => 'bukti-bayar/'.fake()->uuid().'.jpg',
            'status' => StatusPembayaran::MenungguValidasi,
            'nominal' => fake()->numberBetween(500000, 1500000),
            'periode' => now()->locale('id')->translatedFormat('F Y'),
            'divalidasi_pada' => null,
        ];
    }

    // Membuat state pembayaran berstatus lunas dengan waktu validasi.
    public function lunas(): static
    {
        return $this->state(fn () => [
            'status' => StatusPembayaran::Lunas,
            'divalidasi_pada' => now(),
        ]);
    }
}
