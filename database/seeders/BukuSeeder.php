<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Buku::create([
            'kode_buku' => 'BK001',
            'judul_buku' => 'Laravel Dasar',
            'penerbit' => 'Informatika Press',
            'pengarang' => 'Txreey',
            'tahun_terbit' => '2020',
            'cover' => null // biarkan kosong dulu, bisa upload nanti
        ]);

        Buku::create([
            'kode_buku' => 'BK002',
            'judul_buku' => 'Mastering PHP',
            'penerbit' => 'Gramedia',
            'pengarang' => 'Kim Drian',
            'tahun_terbit' => '2021',
            'cover' => null
        ]);

        Buku::create([
            'kode_buku' => 'BK003',
            'judul_buku' => 'Belajar MySQL',
            'penerbit' => 'Deepublish',
            'pengarang' => 'Aduy arian',
            'tahun_terbit' => '2022',
            'cover' => null
        ]);

        Buku::create([
            'kode_buku' => 'BK004',
            'judul_buku' => 'Php Dasar',
            'penerbit' => 'Deepublish',
            'pengarang' => 'Kak Remon',
            'tahun_terbit' => '2023',
            'cover' => null
        ]);

        Buku::create([
            'kode_buku' => 'BK005',
            'judul_buku' => 'Mengghargai',
            'penerbit' => 'Gramedia',
            'pengarang' => 'Tri Arian',
            'tahun_terbit' => '2024',
            'cover' => null
        ]);
    }
}
