<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Bikin Akun Admin
        User::create([
            'nis' => 'admin', // Kita pakai 'admin' sebagai username-nya
            'password' => Hash::make('admin123'), // Passwordnya admin123
            'kelas' => null,
            'role' => 'admin'
        ]);

        // 2. Bikin Akun Siswa (Untuk tes nanti)
        User::create([
            'nis' => '12345',
            'password' => Hash::make('siswa123'),
            'kelas' => 'XII RPL',
            'role' => 'siswa'
        ]);

        // 3. Bikin Data Kategori
        Kategori::create(['ket_kategori' => 'Fasilitas Sekolah']);
        Kategori::create(['ket_kategori' => 'Kebersihan']);
        Kategori::create(['ket_kategori' => 'Pelayanan']);
    }
}