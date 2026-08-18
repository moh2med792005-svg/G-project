<?php

namespace App\Services;

use App\Models\Job;
use App\Models\User;

class SkillGapService
{
    /**
     * Identify missing skills for a candidate based on a specific job.
     */
    public function getMissingSkills(User $candidate, Job $job): array
    {
        $candidateSkills = array_filter(array_map('trim', explode(',', strtolower($candidate->skills ?? ''))));
        $jobSkills = array_filter(array_map('trim', explode(',', strtolower($job->required_skills ?? ''))));

        $missingSkills = array_diff($jobSkills, $candidateSkills);

        return array_values($missingSkills);
    }

    /**
     * Comprehensive gap analysis.
     */
    public function analyze(User $candidate, Job $job): array
    {
        $candidateSkills = array_filter(array_map('trim', explode(',', strtolower($candidate->skills ?? ''))));
        $jobSkills = array_filter(array_map('trim', explode(',', strtolower($job->required_skills ?? ''))));

        $matchingSkills = array_intersect($jobSkills, $candidateSkills);
        $missingSkills = array_diff($jobSkills, $candidateSkills);

        return [
            'matching_skills' => array_values($matchingSkills),
            'missing_skills' => array_values($missingSkills),
        ];
    }
}
