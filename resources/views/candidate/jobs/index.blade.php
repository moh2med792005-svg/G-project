<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Find Jobs') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Search Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <form method="GET" action="{{ route('candidate.jobs.index') }}" class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <x-text-input id="search" name="search" type="text" class="w-full" placeholder="Search by title, skills or keywords..." value="{{ request('search') }}" />
                    </div>
                    <div class="w-full md:w-64">
                        <select name="category" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-primary-button type="submit" class="w-full md:w-auto h-full">Search</x-primary-button>
                    </div>
                </form>
            </div>

            <!-- Jobs List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if($jobs->count() > 0)
                    <div class="space-y-4">
                        @foreach($jobs as $job)
                            <div class="border rounded-lg p-4 flex flex-col md:flex-row justify-between items-start md:items-center hover:bg-gray-50 transition">
                                <div class="flex-1">
                                    <h4 class="text-xl font-bold text-gray-900">
                                        <a href="{{ route('candidate.jobs.show', $job->id) }}" class="hover:text-blue-600">{{ $job->title }}</a>
                                    </h4>
                                    <div class="text-sm text-gray-500 mt-2 space-x-4">
                                        @if($job->category)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                                {{ $job->category->name }}
                                            </span>
                                        @endif
                                        <span>📍 {{ $job->location }}</span>
                                        <span>💼 {{ $job->work_type }}</span>
                                        <span>💰 ${{ number_format($job->salary) }}</span>
                                    </div>
                                    <p class="mt-3 text-sm text-gray-600 line-clamp-2">{{ Str::limit($job->description, 150) }}</p>
                                    
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        @foreach(explode(',', $job->required_skills) as $skill)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                                {{ trim($skill) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="mt-4 md:mt-0 md:ml-6 flex flex-col items-end whitespace-nowrap">
                                    <p class="text-xs text-gray-500 mb-2">Deadline: {{ \Carbon\Carbon::parse($job->application_deadline)->format('M d, Y') }}</p>
                                    <a href="{{ route('candidate.jobs.show', $job->id) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-6">
                        {{ $jobs->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No jobs found</h3>
                        <p class="mt-1 text-sm text-gray-500">Try adjusting your search or category filter.</p>
                        <div class="mt-6">
                            <a href="{{ route('candidate.jobs.index') }}" class="text-indigo-600 hover:text-indigo-900">Clear filters</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>