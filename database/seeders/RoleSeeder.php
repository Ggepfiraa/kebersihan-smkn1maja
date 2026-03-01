<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat Role
        $admin = Role::create(['name' => 'admin']);
        $guru = Role::create(['name' => 'guru']);

        // Membuat Akun Admin Contoh untuk SMKN 1 Maja
        $userAdmin = User::create([
            'name' => 'Admin Kebersihan',
            'email' => 'admin@smkn1maja.sch.id',
            'password' => bcrypt('password123')
        ]);

        $userAdmin->assignRole($admin);
    }
}