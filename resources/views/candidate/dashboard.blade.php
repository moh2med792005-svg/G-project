<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Candidate Dashboard') }}
            </h2>
            <span class="text-sm text-gray-600">Welcome back, <strong>{{ auth()->user()->name }}</strong>!</span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Profile Completion -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold text-gray-700 mb-2">Profile Status</h3>
                    @if(empty($user->skills) || empty($user->resume_path))
                        <p class="text-sm text-red-500 mb-4">Your profile is incomplete. Add skills and resume to get better job matches.</p>
                        <a href="{{ route('candidate.profile.edit') }}" class="text-blue-600 hover:underline text-sm">Complete Profile &rarr;</a>
                    @else
                        <p class="text-sm text-green-600 mb-4">Your profile is complete! You are ready to receive top job recommendations.</p>
                        <a href="{{ route('candidate.profile.edit') }}" class="text-blue-600 hover:underline text-sm">Update Profile &rarr;</a>
                    @endif
                </div>

                <!-- Applications Count -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold text-gray-700 mb-2">Total Applications</h3>
                    <p class="text-3xl font-bold text-blue-600">{{ $totalApplications }}</p>
                    <a href="{{ route('candidate.applications.index') }}" class="text-blue-600 hover:underline text-sm mt-4 inline-block">View Applications &rarr;</a>
                </div>

                <!-- AI Assistant Promo -->
                <div class="bg-gradient-to-r from-blue-500 to-indigo-600 overflow-hidden shadow-sm sm:rounded-lg p-6 text-white">
                    <h3 class="text-lg font-bold mb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        AI Job Assistant
                    </h3>
                    <p class="text-sm mb-4 text-blue-100">Chat with our AI to analyze your skills, prepare for interviews, or find the perfect job.</p>
                    <a href="{{ route('candidate.ai-assistant') }}" class="bg-white text-blue-600 px-4 py-2 rounded-md text-sm font-semibold hover:bg-gray-100 transition">Start Chat</a>
                </div>
            </div>

            <!-- Recommended Jobs -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">AI Recommended Jobs</h3>
                @if(count($recommendedJobs) > 0)
                    <div class="space-y-4">
                        @foreach($recommendedJobs as $item)
                            @php
                                $jobItem = is_array($item) ? ($item['job'] ?? $item) : $item;
                                $score = is_array($item) ? ($item['score'] ?? ($jobItem->matching_score ?? 0)) : ($jobItem->matching_score ?? 0);
                            @endphp
                            @if($jobItem)
                                <div class="border rounded-lg p-4 flex flex-col md:flex-row justify-between items-start md:items-center hover:bg-gray-50 transition">
                                    <div>
                                        <h4 class="text-lg font-semibold text-gray-900">{{ $jobItem->title }}</h4>
                                        <div class="text-sm text-gray-500 mt-1 space-x-4">
                                            <span>{{ $jobItem->location }}</span>
                                            <span>{{ $jobItem->work_type }}</span>
                                            <span>${{ number_format($jobItem->salary) }}</span>
                                        </div>
                                        <div class="mt-2">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                Match: {{ $score }}%
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mt-4 md:mt-0 flex flex-col items-end">
                                        <a href="{{ route('candidate.jobs.show', $jobItem->id) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">Complete your profile with skills to get AI job recommendations.</p>
                @endif
            </div>

            <!-- Recent Applications -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center border-b pb-2 mb-4">
                    <h3 class="text-xl font-bold text-gray-800">Recent Applications</h3>
                    <a href="{{ route('candidate.applications.index') }}" class="text-blue-600 hover:underline text-sm">View All</a>
                </div>
                
                @if($applications->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Job Title</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applied Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($applications as $app)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $app->job->title }}</div>
                                            <div class="text-sm text-gray-500">{{ $app->job->category->name ?? '' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $app->created_at->format('M d, Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $statusClasses = [
                                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                                    'reviewed' => 'bg-blue-100 text-blue-800',
                                                    'interview' => 'bg-purple-100 text-purple-800',
                                                    'accepted' => 'bg-green-100 text-green-800',
                                                    'rejected' => 'bg-red-100 text-red-800',
                                                ];
                                                $class = $statusClasses[$app->status] ?? 'bg-gray-100 text-gray-800';
                                            @endphp
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $class }}">
                                                {{ ucfirst($app->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">You haven't applied to any jobs yet.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
