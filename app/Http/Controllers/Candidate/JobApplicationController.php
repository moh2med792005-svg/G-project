<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    public function index()
    {
        $applications = auth()->user()->jobApplications()->with('job.category')->latest()->paginate(10);
        
        return view('candidate.applications.index', compact('applications'));
    }

    public function store(Request $request, Job $job)
    {
        // Check if already applied
        if (auth()->user()->jobApplications()->where('job_id', $job->id)->exists()) {
            return back()->with('error', 'You have already applied for this job.');
        }

        JobApplication::create([
            'user_id' => auth()->id(),
            'job_id' => $job->id,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Successfully applied for the job!');
    }

    public function destroy(Job $job)
    {
        $application = auth()->user()->jobApplications()->where('job_id', $job->id)->first();
        if ($application) {
            $application->delete();
            return back()->with('success', 'Application withdrawn.');
        }
        return back()->with('error', 'Application not found.');
    }
}