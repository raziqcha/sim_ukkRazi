<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Siswa;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat Akun Admin
        User::create([
            'username' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // Buat Akun Siswa
        Siswa::create([
            'NISN' => '12345678',
            'password' => Hash::make('password'),
            'Nama' => 'Siswa Raziq',
            'Kelas' => 'XII',
            'Jurusan' => 'Rekayasa Perangkat Lunak',
        ]);

        $this->call([
            KategoriSeeder::class,
        ]);
    }
}
