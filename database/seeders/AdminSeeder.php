<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    /**
     * Membuat role "admin" dan akun administrator (pakar/pengelola).
     */
    public function run(): void
    {
        $role = Role::firstOrCreate(['name' => 'admin']);
        $admin = User::firstOrCreate(
            ['email' => 'admin@pakar.test'],
            ['name' => 'Administrator', 'password' => Hash::make('password')]
        );
        $admin->assignRole($role);
        // Akun tanpa role admin, untuk menguji bahwa login ditolak
        User::firstOrCreate(
            ['email' => 'tamu@pakar.test'],
            ['name' => 'Tamu', 'password' => Hash::make('password')]
        );
    }
}