<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = Kategori::pluck('id');

        Buku::factory()->count(5)->create([
            'kategori_id' => $kategori->random(),
        ]);
    }
}
