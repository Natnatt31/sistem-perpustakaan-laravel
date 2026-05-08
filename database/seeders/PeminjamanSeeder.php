<?php

namespace Database\Seeders;

use App\Models\Peminjaman;
use App\Models\Siswa;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Database\Seeder;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        Peminjaman::factory()->count(5)->create([
            'siswa_id' => Siswa::inRandomOrder()->first()->id,
            'buku_id'  => Buku::inRandomOrder()->first()->id,
            'user_id'  => User::inRandomOrder()->first()->id,
        ]);
    }
}
