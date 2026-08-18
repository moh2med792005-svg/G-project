<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@aijobhub.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Specific Candidate user
        User::factory()->create([
            'name' => 'Mohamed Candidate',
            'email' => 'candidate@aijobhub.com',
            'password' => Hash::make('password'),
            'role' => 'candidate',
            'age' => 25,
            'job_title' => 'Laravel Developer',
            'profile_description' => 'I am a passionate Laravel developer with 3 years of experience building scalable web applications.',
            'phone' => '1234567890',
            'skills' => 'PHP, Laravel, MySQL, Git, Tailwind CSS',
        ]);

        // 9 More Random Candidates
        for ($i = 1; $i <= 9; $i++) {
            User::factory()->create([
                'name' => "Candidate $i",
                'email' => "candidate$i@example.com",
                'password' => Hash::make('password'),
                'role' => 'candidate',
                'age' => rand(20, 40),
                'job_title' => ['Frontend Developer', 'Backend Developer', 'Data Scientist', 'Designer'][rand(0, 3)],
                'profile_description' => "Enthusiastic professional looking for new opportunities.",
                'skills' => 'Python, JavaScript, React, SQL',
            ]);
        }
    }
}
