<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Services\JobMatchingService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(JobMatchingService $matchingService)
    {
        $user = auth()->user();
        
        // Get recommended jobs
        $recommendedJobs = $matchingService->matchJobsForCandidate($user);
        
        // Get recent applications
        $applications = JobApplication::with('job')->where('user_id', $user->id)->latest()->take(5)->get();
        
        // Count total applications
        $totalApplications = JobApplication::where('user_id', $user->id)->count();

        return view('candidate.dashboard', compact('recommendedJobs', 'applications', 'totalApplications', 'user'));
    }
}