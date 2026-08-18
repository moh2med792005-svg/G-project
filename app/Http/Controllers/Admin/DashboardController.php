<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_jobs' => Job::count(),
            'total_candidates' => User::where('role', 'candidate')->count(),
            'total_applications' => JobApplication::count(),
            'recent_applications' => JobApplication::with(['user', 'job'])->latest()->take(5)->get(),
            'recent_jobs' => Job::with('category')->latest()->take(5)->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}