<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CandidateProfileController extends Controller
{
    public function edit()
    {
        return view('candidate.profile.edit', [
            'user' => auth()->user()
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'age' => 'nullable|integer|min:16|max:100',
            'job_title' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'skills' => 'nullable|string|max:1000',
            'profile_description' => 'nullable|string|max:2000',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120', // Max 5MB
        ]);

        if ($request->hasFile('resume')) {
            if ($user->resume_path && Storage::exists($user->resume_path)) {
                Storage::delete($user->resume_path);
            }
            $path = $request->file('resume')->store('resumes', 'public');
            $validated['resume_path'] = $path;
        }

        $user->update($validated);

        return redirect()->route('candidate.profile.edit')->with('status', 'profile-updated');
    }
}