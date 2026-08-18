<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    public function index()
    {
        $applications = JobApplication::with(['job', 'user'])->latest()->paginate(15);
        return view('admin.applications.index', compact('applications'));
    }

    public function updateStatus(Request $request, JobApplication $application)
    {
        $request->validate([
            'status' => 'required|in:pending,reviewed,interview,accepted,rejected'
        ]);

        $application->update(['status' => $request->status]);

        return back()->with('success', 'Application status updated successfully.');
    }
}