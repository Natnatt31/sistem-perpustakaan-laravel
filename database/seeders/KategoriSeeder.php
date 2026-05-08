<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        Kategori::create([
            'nama_kategori' => 'Novel',
            'keterangan' => 'Buku cerita fiksi',
        ]);

        Kategori::create([
            'nama_kategori' => 'Pelajaran',
            'keterangan' => 'Buku pendidikan sekolah',
        ]);

        Kategori::create([
            'nama_kategori' => 'Komik',
            'keterangan' => 'Buku cerita bergambar',
        ]);
    }
}
