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
    public function definition(): array
    {
        return [
            'no_kamar' => strtoupper(fake()->unique()->bothify('?#')),
            'tipe' => fake()->randomElement(['Standar', 'VIP', 'Hemat']),
            'harga' => fake()->numberBetween(500000, 1500000),
            'status' => StatusKamar::Tersedia,
        ];
    }

    public function terisi(): static
    {
        return $this->state(fn () => ['status' => StatusKamar::Terisi]);
    }
}
