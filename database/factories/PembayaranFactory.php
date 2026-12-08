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
    protected $model = Pembayaran::class;

    public function definition(): array
    {
        return [
            'kamar_id' => Kamar::factory(),
            'penghuni_id' => null,
            'nama_pengirim' => fake()->name(),
            'bukti_bayar' => 'bukti-bayar/'.fake()->uuid().'.jpg',
            'status' => StatusPembayaran::MenungguValidasi,
            'nominal' => fake()->numberBetween(500000, 1500000),
            'periode' => now()->translatedFormat('F Y'),
            'divalidasi_pada' => null,
        ];
    }
}
