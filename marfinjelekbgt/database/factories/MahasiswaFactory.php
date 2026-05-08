<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Mahasiswa>
 */
class MahasiswaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nim' => $this->faker->unique()->numerify('###########'),
            'nama' => $this->faker->name(),
            'tempat_lahir' => $this->faker->city(),
            'tanggal_lahir' => $this->faker->date(),
            'fakultas' => $this->faker->randomElement(['Teknik', 'Ekonomi', 'Hukum', 'Kedokteran', 'Ilmu Komputer', 'Sastra', 'Psikologi', 'Pertanian']),
            'jurusan' => $this->faker->randomElement(['Informatika', 'Sistem Informasi', 'Manajemen', 'Akuntansi', 'Ilmu Hukum']),
            'ipk' => $this->faker->randomFloat(2, 2.0, 4.0),
        ];
    }
}
