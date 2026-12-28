<?php

namespace Database\Factories;

use App\Enums\StatusKamar;
use App\Models\Kamar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kamar>
 */
class KamarFactory extends Factory
{
    // Mendefinisikan data palsu dasar untuk model kamar.
    public function definition(): array
    {
        return [
            'no_kamar' => strtoupper(fake()->unique()->bothify('?#')),
            'tipe' => fake()->randomElement(Kamar::TIPE_KAMAR),
            'harga' => fake()->numberBetween(500000, 1500000),
            'status' => StatusKamar::Tersedia,
        ];
    }

    // Membuat state kamar berstatus terisi.
    public function terisi(): static
    {
        return $this->state(fn () => ['status' => StatusKamar::Terisi]);
    }
}
