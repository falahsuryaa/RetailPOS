<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Buat role
        Role::create(['name' => 'superadmin']);
        Role::create(['name' => 'manager']);
        Role::create(['name' => 'kasir']);

        // Buat akun Super Admin
        $user = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@retailpos.com',
            'password' => Hash::make('password123'),
        ]);

        $user->assignRole('superadmin');
    }
}