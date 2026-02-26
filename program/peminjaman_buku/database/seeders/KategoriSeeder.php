<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategori = [
            ['nama' => 'Fiksi', 'deskripsi' => 'Buku cerita fiksi dan novel'],
            ['nama' => 'Non-Fiksi', 'deskripsi' => 'Buku pengetahuan umum'],
            ['nama' => 'Teknologi', 'deskripsi' => 'Buku tentang teknologi dan programming'],
            ['nama' => 'Seni & Budaya', 'deskripsi' => 'Buku tentang seni, budaya, dan sejarah'],
            ['nama' => 'Pelajaran', 'deskripsi' => 'Buku pelajaran untuk siswa'],
            ['nama' => 'Referensi', 'deskripsi' => 'Buku referensi dan panduan'],
        ];

        foreach ($kategori as $kat) {
            Kategori::create($kat);
        }
    }
}
