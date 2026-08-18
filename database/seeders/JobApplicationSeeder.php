<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Database\Seeder;

class JobApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $candidate = User::where('email', 'candidate@aijobhub.com')->first();
        $job = Job::first();

        if ($candidate && $job) {
            JobApplication::create([
                'user_id' => $candidate->id,
                'job_id' => $job->id,
                'status' => 'pending',
            ]);
        }
    }
}
