<?php

namespace App\Services;

use App\Models\Job;
use App\Models\User;
use Illuminate\Support\Collection;

class JobMatchingService
{
    /**
     * Calculate the match percentage between a candidate and a job.
     */
    public function calculateMatchPercentage(User $candidate, Job $job): int
    {
        $candidateSkills = array_filter(array_map('trim', explode(',', strtolower($candidate->skills ?? ''))));
        $jobSkills = array_filter(array_map('trim', explode(',', strtolower($job->required_skills ?? ''))));

        if (empty($jobSkills)) {
            return 100;
        }

        $matchedSkills = array_intersect($candidateSkills, $jobSkills);
        $percentage = (count($matchedSkills) / count($jobSkills)) * 100;

        return (int) round($percentage);
    }

    /**
     * Calculate score alias for test compatibility.
     */
    public function calculateScore(User $candidate, Job $job): int
    {
        return $this->calculateMatchPercentage($candidate, $job);
    }

    /**
     * Match jobs for candidate sorted by compatibility.
     *
     * @param User $candidate
     * @param int $limit
     * @return Collection
     */
    public function matchJobsForCandidate(User $candidate, int $limit = 5): Collection
    {
        $jobs = Job::with('category')->latest()->get();

        $scoredJobs = $jobs->map(function ($job) use ($candidate) {
            $job->matching_score = $this->calculateMatchPercentage($candidate, $job);
            return $job;
        });

        return $scoredJobs->sortByDesc('matching_score')->take($limit)->values();
    }
}
