<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Job;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        $programmingId = Category::where('name', 'Programming')->first()->id ?? 1;
        $designId = Category::where('name', 'Design')->first()->id ?? 2;
        $marketingId = Category::where('name', 'Marketing')->first()->id ?? 3;
        
        $jobs = [
            [
                'title' => 'Laravel Backend Developer',
                'description' => 'We are looking for an experienced Laravel developer to join our team.',
                'required_skills' => 'PHP, Laravel, MySQL, REST APIs',
                'category_id' => $programmingId,
                'location' => 'New York, USA',
                'work_type' => 'Remote',
                'salary' => 80000.00,
                'application_deadline' => Carbon::now()->addDays(30),
            ],
            [
                'title' => 'Frontend React Developer',
                'description' => 'Join our awesome frontend team building the next generation UI.',
                'required_skills' => 'JavaScript, React, Tailwind CSS, HTML',
                'category_id' => $programmingId,
                'location' => 'San Francisco, USA',
                'work_type' => 'Hybrid',
                'salary' => 90000.00,
                'application_deadline' => Carbon::now()->addDays(15),
            ],
            [
                'title' => 'Senior UI/UX Designer',
                'description' => 'Looking for a creative UI/UX designer with Figma expertise.',
                'required_skills' => 'Figma, UI Design, UX Research, Wireframing',
                'category_id' => $designId,
                'location' => 'London, UK',
                'work_type' => 'On-site',
                'salary' => 75000.00,
                'application_deadline' => Carbon::now()->addDays(20),
            ],
            [
                'title' => 'Digital Marketing Specialist',
                'description' => 'Grow our audience and manage our ad campaigns.',
                'required_skills' => 'SEO, Google Ads, Content Marketing',
                'category_id' => $marketingId,
                'location' => 'Berlin, Germany',
                'work_type' => 'Remote',
                'salary' => 60000.00,
                'application_deadline' => Carbon::now()->addDays(10),
            ],
        ];

        // Add 16 more random jobs to reach 20
        $workTypes = ['Remote', 'On-site', 'Hybrid'];
        
        foreach ($jobs as $job) {
            Job::create($job);
        }

        for ($i = 5; $i <= 20; $i++) {
            Job::create([
                'title' => "Generic Job Position $i",
                'description' => "This is a generic job description for position $i.",
                'required_skills' => 'Skill A, Skill B, Skill C',
                'category_id' => rand(1, 7),
                'location' => "City $i, Country",
                'work_type' => $workTypes[array_rand($workTypes)],
                'salary' => rand(40000, 120000),
                'application_deadline' => Carbon::now()->addDays(rand(5, 60)),
            ]);
        }
    }
}
