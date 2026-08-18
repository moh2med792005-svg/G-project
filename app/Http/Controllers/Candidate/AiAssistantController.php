<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Services\AiService;
use App\Models\Job;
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
        return view('candidate.ai-assistant.index');
    }

    public function ask(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:1000'
        ]);

        $user = auth()->user();
        $userContext = "I am a candidate. My job title is {$user->job_title}. My skills are {$user->skills}. ";
        
        $prompt = "You are an AI career assistant for a job board called AI JobHub. " .
                  "Context about the user: " . $userContext . 
                  "The user asks: " . $request->question . " " .
                  "Please provide a helpful, encouraging, and concise response.";

        $response = $this->aiService->ask($prompt);

        return response()->json([
            'answer' => \Illuminate\Support\Str::markdown($response)
        ]);
    }
}
