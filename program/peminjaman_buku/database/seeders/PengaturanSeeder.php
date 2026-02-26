<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pengaturan = [
            [
                'kunci' => 'denda_per_hari',
                'nilai' => '5000',
            ],
            [
                'kunci' => 'durasi_peminjaman_default_hari',
                'nilai' => '7',
            ],
            [
                'kunci' => 'judul_perpustakaan',
                'nilai' => 'Perpustakaan Sekolah',
            ],
            [
                'kunci' => 'alamat_perpustakaan',
                'nilai' => 'Jalan Pendidikan No. 123, Jakarta',
            ],
            [
                'kunci' => 'jam_buka',
                'nilai' => '07:00',
            ],
            [
                'kunci' => 'jam_tutup',
                'nilai' => '16:00',
            ],
            [
                'kunci' => 'max_peminjaman_per_siswa',
                'nilai' => '3',
            ],
        ];

        foreach ($pengaturan as $item) {
            Pengaturan::updateOrCreate(
                ['kunci' => $item['kunci']],
                ['nilai' => $item['nilai']]
            );
        }
    }
}
