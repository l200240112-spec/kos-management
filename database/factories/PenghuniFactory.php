<?php

namespace Database\Factories;

use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Penghuni>
 */
class PenghuniFactory extends Factory
{
    protected $model = Penghuni::class;

    public function definition(): array
    {
        return [
            'kamar_id' => Kamar::factory(),
            'nama' => fake()->name(),
            'no_hp' => fake()->numerify('08##########'),
            'alamat_asal' => fake()->address(),
            'tanggal_masuk' => fake()->dateTimeBetween('-2 years')->format('Y-m-d'),
        ];
    }
}
