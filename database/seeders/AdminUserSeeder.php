<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Crea el único usuario administrador del sistema.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'danith2468@gmail.com'],
            [
                'name' => 'Admin DaniShop',
                'password' => Hash::make('1079176426'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}
