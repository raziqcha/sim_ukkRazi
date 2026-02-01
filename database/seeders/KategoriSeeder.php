<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            'Ruang Kelas',
            'Toilet',
            'Listrik',
            'Lab / Bengkel',
            'Perpustakaan',
            'Kantin',
            'Halaman / Parkir',
            'Kebersihan',
            'Keamanan'
        ];

        foreach ($kategoris as $k) {
            Kategori::create(['ket_kategori' => $k]);
        }
    }
}
