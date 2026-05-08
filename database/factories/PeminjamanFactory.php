<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Peminjaman>
 */
class PeminjamanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
 {
    $status = $this->faker->randomElement(['dipinjam', 'dikembalikan']);

    return [
        'siswa_id' => \App\Models\Siswa::factory(),
        'buku_id' => \App\Models\Buku::factory(),
        'user_id' => \App\Models\User::factory(),
        'tanggal_pinjam' => $this->faker->date(),
        'tanggal_kembali' => $status === 'dikembalikan' ? $this->faker->date() : null,
        'status' => $status,
    ];
}
}
