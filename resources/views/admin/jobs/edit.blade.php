<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($job) ? __('Edit Job') : __('Create Job') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form method="POST" action="{{ isset($job) ? route('admin.jobs.update', $job->id) : route('admin.jobs.store') }}" class="space-y-6">
                    @csrf
                    @if(isset($job))
                        @method('PUT')
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="title" :value="__('Job Title')" />
                            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title', $job->title ?? '')" required autofocus />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="category_id" :value="__('Category')" />
                            <select id="category_id" name="category_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ (old('category_id', $job->category_id ?? '') == $category->id) ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="location" :value="__('Location')" />
                            <x-text-input id="location" class="block mt-1 w-full" type="text" name="location" :value="old('location', $job->location ?? '')" required placeholder="e.g. Remote, New York, etc." />
                            <x-input-error :messages="$errors->get('location')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="work_type" :value="__('Work Type')" />
                            <select id="work_type" name="work_type" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="Remote" {{ (old('work_type', $job->work_type ?? '') == 'Remote') ? 'selected' : '' }}>Remote</option>
                                <option value="Hybrid" {{ (old('work_type', $job->work_type ?? '') == 'Hybrid') ? 'selected' : '' }}>Hybrid</option>
                                <option value="On-site" {{ (old('work_type', $job->work_type ?? '') == 'On-site') ? 'selected' : '' }}>On-site</option>
                            </select>
                            <x-input-error :messages="$errors->get('work_type')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="salary" :value="__('Salary ($)')" />
                            <x-text-input id="salary" class="block mt-1 w-full" type="number" name="salary" :value="old('salary', $job->salary ?? '')" required />
                            <x-input-error :messages="$errors->get('salary')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="application_deadline" :value="__('Application Deadline')" />
                            <x-text-input id="application_deadline" class="block mt-1 w-full" type="date" name="application_deadline" :value="old('application_deadline', isset($job) ? \Carbon\Carbon::parse($job->application_deadline)->format('Y-m-d') : '')" required />
                            <x-input-error :messages="$errors->get('application_deadline')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="required_skills" :value="__('Required Skills (comma separated)')" />
                        <x-text-input id="required_skills" class="block mt-1 w-full" type="text" name="required_skills" :value="old('required_skills', $job->required_skills ?? '')" required placeholder="e.g. PHP, Laravel, React" />
                        <x-input-error :messages="$errors->get('required_skills')" class="mt-2" />
                        <p class="text-xs text-gray-500 mt-1">These skills are used by our AI to match the best candidates.</p>
                    </div>

                    <div>
                        <x-input-label for="description" :value="__('Job Description')" />
                        <textarea id="description" name="description" rows="6" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('description', $job->description ?? '') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <a href="{{ route('admin.jobs.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 mr-3">
                            Cancel
                        </a>
                        <x-primary-button>
                            {{ isset($job) ? __('Update Job') : __('Create Job') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>