<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    public function index()
    {
        $candidates = User::where('role', 'candidate')->latest()->paginate(15);
        return view('admin.candidates.index', compact('candidates'));
    }

    public function show(User $user)
    {
        if ($user->role !== 'candidate') {
            abort(404);
        }
        
        $user->load('jobApplications.job');
        
        return view('admin.candidates.show', compact('user'));
    }
}
