<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Stats -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center justify-center">
                    <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider mb-2">Total Jobs</h3>
                    <p class="text-4xl font-bold text-indigo-600">{{ $stats['total_jobs'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center justify-center">
                    <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider mb-2">Total Candidates</h3>
                    <p class="text-4xl font-bold text-green-600">{{ $stats['total_candidates'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center justify-center">
                    <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider mb-2">Total Applications</h3>
                    <p class="text-4xl font-bold text-blue-600">{{ $stats['total_applications'] }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Recent Jobs -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-800">Recent Jobs</h3>
                        <a href="{{ route('admin.jobs.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">View All</a>
                    </div>
                    <ul class="divide-y divide-gray-200">
                        @foreach($stats['recent_jobs'] as $job)
                            <li class="p-6 hover:bg-gray-50">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="text-sm font-medium text-indigo-600 truncate">{{ $job->title }}</p>
                                        <p class="text-sm text-gray-500">{{ $job->category->name ?? 'Uncategorized' }} &middot; {{ $job->work_type }}</p>
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ $job->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Recent Applications -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-800">Recent Applications</h3>
                        <a href="{{ route('admin.applications.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">View All</a>
                    </div>
                    <ul class="divide-y divide-gray-200">
                        @foreach($stats['recent_applications'] as $app)
                            <li class="p-6 hover:bg-gray-50">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $app->user->name }}</p>
                                        <p class="text-sm text-gray-500">applied for <span class="font-medium">{{ $app->job->title }}</span></p>
                                    </div>
                                    <div>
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
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
