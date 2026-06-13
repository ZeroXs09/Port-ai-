<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@adriantikta.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('secret123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@adriantikta.com'],
            [
                'name' => 'Regular User',
                'password' => bcrypt('secret123'),
                'role' => 'user',
            ]
        );
    }
}
