<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\JobController as AdminJobController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\JobApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\CandidateController as AdminCandidateController;
use App\Http\Controllers\Admin\AiAssistantController as AdminAiAssistantController;
use App\Http\Controllers\Candidate\DashboardController as CandidateDashboardController;
use App\Http\Controllers\Candidate\JobController as CandidateJobController;
use App\Http\Controllers\Candidate\JobApplicationController as CandidateApplicationController;
use App\Http\Controllers\Candidate\AiAssistantController as CandidateAiAssistantController;
use App\Http\Controllers\CandidateProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('candidate.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Candidate Routes
Route::middleware(['auth', 'verified'])->prefix('candidate')->name('candidate.')->group(function () {
    Route::get('/dashboard', [CandidateDashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/profile', [CandidateProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [CandidateProfileController::class, 'update'])->name('profile.update');
    
    Route::get('/jobs', [CandidateJobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/{job}', [CandidateJobController::class, 'show'])->name('jobs.show');
    
    Route::get('/applications', [CandidateApplicationController::class, 'index'])->name('applications.index');
    Route::post('/jobs/{job}/apply', [CandidateApplicationController::class, 'store'])->name('jobs.apply');
    Route::delete('/jobs/{job}/apply', [CandidateApplicationController::class, 'destroy'])->name('jobs.apply.destroy');
    
    Route::get('/ai-assistant', [CandidateAiAssistantController::class, 'index'])->name('ai-assistant');
    Route::post('/ai-assistant/ask', [CandidateAiAssistantController::class, 'ask'])->name('ai-assistant.ask');
});

// Admin Routes
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('jobs', AdminJobController::class);
    
    Route::get('/applications', [AdminApplicationController::class, 'index'])->name('applications.index');
    Route::put('/applications/{application}/status', [AdminApplicationController::class, 'updateStatus'])->name('applications.update-status');
    
    Route::get('/candidates', [AdminCandidateController::class, 'index'])->name('candidates.index');
    Route::get('/candidates/{user}', [AdminCandidateController::class, 'show'])->name('candidates.show');
    
    Route::get('/ai-assistant', [AdminAiAssistantController::class, 'index'])->name('ai-assistant');
    Route::post('/ai-assistant/ask', [AdminAiAssistantController::class, 'ask'])->name('ai-assistant.ask');
});

// Default Breeze Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
