<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Buku>
 */
class BukuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => $this->faker->sentence(4),
            'pengarang' => $this->faker->name,
            'cover' => null,
            'tahun_terbit' => $this->faker->year,
             'kategori_id' => \App\Models\Kategori::factory(),
            'penerbit_id' => \App\Models\Penerbit::factory(),
        ];
    }
}
