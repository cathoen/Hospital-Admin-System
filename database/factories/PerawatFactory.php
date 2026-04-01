<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Perawat>
 */
class PerawatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_perawat' => fake()->name(),
            'lama_kerja' => rand(1, 20),
            'username' => fake()->userName(),
            'password' => bcrypt('perawat'),
        ];
    }
}
