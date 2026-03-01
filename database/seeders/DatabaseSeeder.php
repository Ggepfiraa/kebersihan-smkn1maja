<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Utama
        User::create([
            'name' => 'Gegep Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Akun Guru
        User::create([
            'name' => 'Guru SMKN 1 Maja',
            'email' => 'guru@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        // 3. Akun OSIS
        User::create([
            'name' => 'OSIS SMKN 1 Maja',
            'email' => 'osis@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'osis',
        ]);

        // 4. Akun SISWA
        User::create([
            'name' => 'SISWA SMKN 1 Maja',
            'email' => 'siswa@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);

        // Memanggil KelasSeeder
        $this->call([
            KelasSeeder::class,
        ]);
    }
}