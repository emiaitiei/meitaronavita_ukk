<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat user admin default
        User::firstOrCreate(
            ['email' => 'admin@pinjambuku.com'],
            [
                'name' => 'Administrator',
                'no_induk' => 'ADM001',
                'role' => 'admin',
                'password' => bcrypt('admin123'),
            ]
        );

        // Buat user petugas default
        User::firstOrCreate(
            ['email' => 'petugas@pinjambuku.com'],
            [
                'name' => 'Petugas Perpustakaan',
                'no_induk' => 'PET001',
                'kelas' => '-',
                'role' => 'petugas',
                'password' => bcrypt('petugas123'),
            ]
        );

        // Buat user siswa default
        User::firstOrCreate(
            ['email' => 'siswa@pinjambuku.com'],
            [
                'name' => 'Siswa Contoh',
                'no_induk' => 'SIS001',
                'kelas' => '6A',
                'role' => 'siswa',
                'password' => bcrypt('siswa123'),
            ]
        );
    }
}
