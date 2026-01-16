<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Create User') }}
            </h2>
            <a href="{{ route('users.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold rounded-lg transition duration-150 ease-in-out">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Users
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('users.store') }}" class="space-y-6">
                        @csrf

                        <!-- Name -->
                        <div>
                            <x-input-label for="user_name" :value="__('Name')" />
                            <x-text-input id="user_name" 
                                class="mt-1 block w-full" 
                                type="text" 
                                name="user_name" 
                                :value="old('user_name')" 
                                required 
                                autofocus 
                                placeholder="Enter user name" />
                            <x-input-error class="mt-2" :messages="$errors->get('user_name')" />
                        </div>

                        <!-- Email -->
                        <div>
                            <x-input-label for="email_name" :value="__('Email')" />
                            <x-text-input id="email_name" 
                                class="mt-1 block w-full" 
                                type="email" 
                                name="email_name" 
                                :value="old('email_name')" 
                                required 
                                placeholder="Enter email address" />
                            <x-input-error class="mt-2" :messages="$errors->get('email_name')" />
                        </div>

                        <!-- Password -->
                        <div>
                            <x-input-label for="user_password" :value="__('Password')" />
                            <x-text-input id="user_password" 
                                class="mt-1 block w-full" 
                                type="password" 
                                name="user_password" 
                                required 
                                placeholder="Enter password" />
                            <x-input-error class="mt-2" :messages="$errors->get('user_password')" />
                        </div>

                        <!-- Roles -->
                        <div>
                            <x-input-label for="roles" :value="__('Role')" />
                            <select name="roles[]" id="roles" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
                                <option value="">Select Role</option>
                                @foreach ($roles as $key => $role)
                                    <option value="{{ $key }}">{{ $role }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('roles')" />
                        </div>

                        <!-- Form Actions -->
                        <div class="flex items-center justify-end space-x-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <a href="{{ route('users.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-semibold rounded-lg transition duration-150 ease-in-out">
                                Cancel
                            </a>
                            <button type="submit" class="inline-flex items-center px-6 py-2 bg-blue-600 hover:bg-blue-700  font-semibold rounded-lg transition duration-150 ease-in-out">
                               
                                Create User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
