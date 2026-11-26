<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@kampus.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        User::create([
            'name' => 'Petugas Layanan',
            'email' => 'petugas@kampus.ac.id',
            'password' => Hash::make('password'),
            'role' => 'petugas',
        ]);

        foreach (['Fasilitas','Layanan Akademik','Kebersihan','Keamanan','Internet & IT','Lainnya'] as $k) {
            Kategori::create(['nama' => $k]);
        }
    }
}