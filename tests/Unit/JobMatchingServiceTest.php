<?php

namespace Tests\Unit;

use App\Models\Job;
use App\Models\User;
use App\Services\JobMatchingService;
use App\Services\SkillGapService;
use Tests\TestCase;

class JobMatchingServiceTest extends TestCase
{
    public function test_calculate_matching_score_exact_match(): void
    {
        $user = new User([
            'skills' => 'PHP, Laravel, MySQL, Git'
        ]);

        $job = new Job([
            'required_skills' => 'PHP, Laravel, MySQL, Git'
        ]);

        $matchingService = new JobMatchingService();
        $score = $matchingService->calculateScore($user, $job);

        $this->assertEquals(100, $score);
    }

    public function test_calculate_matching_score_partial_match(): void
    {
        $user = new User([
            'skills' => 'PHP, Laravel'
        ]);

        $job = new Job([
            'required_skills' => 'PHP, Laravel, MySQL, Docker'
        ]);

        $matchingService = new JobMatchingService();
        $score = $matchingService->calculateScore($user, $job);

        $this->assertEquals(50, $score);
    }

    public function test_skill_gap_analysis_identifies_missing_skills(): void
    {
        $user = new User([
            'skills' => 'PHP, Laravel'
        ]);

        $job = new Job([
            'required_skills' => 'PHP, Laravel, MySQL, Redis, AWS'
        ]);

        $gapService = new SkillGapService();
        $analysis = $gapService->analyze($user, $job);

        $this->assertCount(2, $analysis['matching_skills']);
        $this->assertCount(3, $analysis['missing_skills']);
        $this->assertContains('mysql', $analysis['missing_skills']);
        $this->assertContains('redis', $analysis['missing_skills']);
        $this->assertContains('aws', $analysis['missing_skills']);
    }
}
