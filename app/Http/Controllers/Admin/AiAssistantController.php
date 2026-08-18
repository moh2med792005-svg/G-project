<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AiService;
use App\Models\Job;
use App\Models\User;
use Illuminate\Http\Request;

class AiAssistantController extends Controller
{
    protected $aiService;

    public function __construct(AiService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function index()
    {
        return view('admin.ai-assistant.index');
    }

    public function ask(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:1000'
        ]);

        $totalJobs = Job::count();
        $totalCandidates = User::where('role', 'candidate')->count();

        $context = "I am an administrator of a job board called AI JobHub. " .
                   "Currently, we have $totalJobs jobs posted and $totalCandidates candidates registered. ";
        
        $prompt = "You are an AI assistant for the admin of AI JobHub. " .
                  "Context: " . $context . 
                  "The admin asks: " . $request->question . " " .
                  "Please provide a helpful, professional, and concise response regarding platform management, hiring trends, or general advice.";

        $response = $this->aiService->ask($prompt);

        return response()->json([
            'answer' => \Illuminate\Support\Str::markdown($response)
        ]);
    }
}
