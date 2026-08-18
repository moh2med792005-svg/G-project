<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Candidate Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <section>
                        <header>
                            <h2 class="text-lg font-medium text-gray-900">
                                {{ __('Profile Information') }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-600">
                                {{ __("Update your account's profile information and email address. Don't forget to add your skills and resume!") }}
                            </p>
                        </header>

                        @if (session('status') === 'profile-updated')
                            <div class="mb-4 font-medium text-sm text-green-600">
                                {{ __('Profile updated successfully.') }}
                            </div>
                        @endif

                        <form method="post" action="{{ route('candidate.profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
                            @csrf
                            @method('put')

                            <div>
                                <x-input-label for="name" :value="__('Name')" />
                                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            </div>

                            <div>
                                <x-input-label for="email" :value="__('Email')" />
                                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
                                <x-input-error class="mt-2" :messages="$errors->get('email')" />
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="age" :value="__('Age')" />
                                    <x-text-input id="age" name="age" type="number" class="mt-1 block w-full" :value="old('age', $user->age)" />
                                    <x-input-error class="mt-2" :messages="$errors->get('age')" />
                                </div>

                                <div>
                                    <x-input-label for="phone" :value="__('Phone Number')" />
                                    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)" />
                                    <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                                </div>
                            </div>

                            <div>
                                <x-input-label for="job_title" :value="__('Current or Desired Job Title')" />
                                <x-text-input id="job_title" name="job_title" type="text" class="mt-1 block w-full" :value="old('job_title', $user->job_title)" placeholder="e.g. Senior Laravel Developer" />
                                <x-input-error class="mt-2" :messages="$errors->get('job_title')" />
                            </div>

                            <div>
                                <x-input-label for="skills" :value="__('Skills (comma separated)')" />
                                <x-text-input id="skills" name="skills" type="text" class="mt-1 block w-full" :value="old('skills', $user->skills)" placeholder="PHP, Laravel, Vue.js, TailwindCSS" />
                                <x-input-error class="mt-2" :messages="$errors->get('skills')" />
                                <p class="text-xs text-gray-500 mt-1">These skills are used by our AI to match you with the best jobs.</p>
                            </div>

                            <div>
                                <x-input-label for="profile_description" :value="__('About Me')" />
                                <textarea id="profile_description" name="profile_description" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="4">{{ old('profile_description', $user->profile_description) }}</textarea>
                                <x-input-error class="mt-2" :messages="$errors->get('profile_description')" />
                            </div>

                            <div>
                                <x-input-label for="resume" :value="__('Resume (PDF, DOC, DOCX)')" />
                                @if($user->resume_path)
                                    <div class="mb-2 text-sm text-gray-600">
                                        Current Resume: <a href="{{ Storage::url($user->resume_path) }}" target="_blank" class="text-blue-600 underline">View</a>
                                    </div>
                                @endif
                                <input type="file" id="resume" name="resume" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                                <x-input-error class="mt-2" :messages="$errors->get('resume')" />
                            </div>

                            <div class="flex items-center gap-4">
                                <x-primary-button>{{ __('Save') }}</x-primary-button>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
            
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
