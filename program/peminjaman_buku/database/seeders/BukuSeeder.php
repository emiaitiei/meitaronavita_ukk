<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoriMap = [
            'Fiksi' => Kategori::where('nama', 'Fiksi')->first()?->id,
            'Non-Fiksi' => Kategori::where('nama', 'Non-Fiksi')->first()?->id,
            'Teknologi' => Kategori::where('nama', 'Teknologi')->first()?->id,
            'Pelajaran' => Kategori::where('nama', 'Pelajaran')->first()?->id,
        ];

        $buku = [
            [
                'judul' => 'Harry Potter and the Philosopher\'s Stone',
                'pengarang' => 'J.K. Rowling',
                'penerbit' => 'Bloomsbury',
                'isbn' => '9780747532699',
                'tahun_terbit' => 1997,
                'kategori_id' => $kategoriMap['Fiksi'],
                'stok' => 5,
                'deskripsi' => 'Petualangan Harry Potter di Hogwarts',
                'rak' => 'A1'
            ],
            [
                'judul' => 'The Lord of the Rings',
                'pengarang' => 'J.R.R. Tolkien',
                'penerbit' => 'Allen & Unwin',
                'isbn' => '9780544003415',
                'tahun_terbit' => 1954,
                'kategori_id' => $kategoriMap['Fiksi'],
                'stok' => 3,
                'deskripsi' => 'Epos fantasi legendaris',
                'rak' => 'A2'
            ],
            [
                'judul' => 'Clean Code',
                'pengarang' => 'Robert C. Martin',
                'penerbit' => 'Prentice Hall',
                'isbn' => '9780132350884',
                'tahun_terbit' => 2008,
                'kategori_id' => $kategoriMap['Teknologi'],
                'stok' => 4,
                'deskripsi' => 'Panduan menulis kode yang bersih dan profesional',
                'rak' => 'B1'
            ],
            [
                'judul' => 'Design Patterns',
                'pengarang' => 'Gang of Four',
                'penerbit' => 'Addison-Wesley',
                'isbn' => '9780201633610',
                'tahun_terbit' => 1994,
                'kategori_id' => $kategoriMap['Teknologi'],
                'stok' => 2,
                'deskripsi' => 'Pola desain untuk software development',
                'rak' => 'B2'
            ],
            [
                'judul' => 'Sapiens',
                'pengarang' => 'Yuval Noah Harari',
                'penerbit' => 'Harvill Secker',
                'isbn' => '9781846558313',
                'tahun_terbit' => 2011,
                'kategori_id' => $kategoriMap['Non-Fiksi'],
                'stok' => 6,
                'deskripsi' => 'Sejarah singkat umat manusia',
                'rak' => 'C1'
            ],
            [
                'judul' => 'Buku Matematika SMA Kelas 10',
                'pengarang' => 'Kementerian Pendidikan',
                'penerbit' => 'Kemdikbud',
                'isbn' => '9788491563801',
                'tahun_terbit' => 2020,
                'kategori_id' => $kategoriMap['Pelajaran'],
                'stok' => 10,
                'deskripsi' => 'Buku pelajaran matematika untuk SMA kelas 10',
                'rak' => 'D1'
            ],
            [
                'judul' => 'Bahasa Indonesia SMA Kelas 11',
                'pengarang' => 'Kementerian Pendidikan',
                'penerbit' => 'Kemdikbud',
                'isbn' => '9788491563808',
                'tahun_terbit' => 2020,
                'kategori_id' => $kategoriMap['Pelajaran'],
                'stok' => 8,
                'deskripsi' => 'Buku pelajaran bahasa Indonesia untuk SMA kelas 11',
                'rak' => 'D2'
            ],
            [
                'judul' => 'The Da Vinci Code',
                'pengarang' => 'Dan Brown',
                'penerbit' => 'Doubleday',
                'isbn' => '9780385503884',
                'tahun_terbit' => 2003,
                'kategori_id' => $kategoriMap['Fiksi'],
                'stok' => 0,
                'deskripsi' => 'Novel misteri yang penuh kejutan',
                'rak' => 'A3'
            ],
        ];

        foreach ($buku as $b) {
            if ($b['kategori_id']) {
                Buku::create($b);
            }
        }
    }
}
