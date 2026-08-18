<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Category;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = Job::with('category')->latest();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('required_skills', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $jobs = $query->paginate(10);
        $categories = Category::all();

        return view('candidate.jobs.index', compact('jobs', 'categories'));
    }

    public function show(Job $job)
    {
        $job->load('category');
        $hasApplied = auth()->user()->jobApplications()->where('job_id', $job->id)->exists();

        return view('candidate.jobs.show', compact('job', 'hasApplied'));
    }
}