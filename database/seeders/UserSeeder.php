<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // 1. Akun Admin (Gegep / Sutini)
        User::create([
            'name' => 'GEGEP ADMIN',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Akun Guru Pembina
        User::create([
            'name' => 'GURU PEMBINA',
            'email' => 'guru@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        // 3. Akun OSIS
        User::create([
            'name' => 'OSIS MAJA',
            'email' => 'osis@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'osis',
        ]);

        // 4. Akun Siswa Maja
        User::create([
            'name' => 'SISWA MAJA',
            'email' => 'siswa@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);
    }
}