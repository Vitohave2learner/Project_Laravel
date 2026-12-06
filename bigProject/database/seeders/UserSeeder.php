<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Admin
        User::updateOrCreate(
            ['email' => 'admin@reuse.com'],
            [
                'username' => 'Admin',
                'password' => 'admin123',
                'role' => 'admin',
            ]
        );

        // Membuat akun Customer
        User::updateOrCreate(
            ['email' => 'customer@reuse.com'],
            [
                'username' => 'Customer',
                'password' => 'customer123',
                'role' => 'customer',
            ]
        );
    }
}
