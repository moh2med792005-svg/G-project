<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@aijobhub.com',
            ],
            [
                'name' => 'AI JobHub Admin',
                'password' => 'Admin@123456',
                'role' => 'admin',
            ]
        );
    }
}