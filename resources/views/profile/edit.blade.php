<x-app-layout>
    <x-slot name="header">
        User Profile Settings
    </x-slot>

    <div class="max-w-3xl space-y-6">
        <!-- Update Profile Information Card -->
        <x-card class="bg-white dark:bg-gray-800">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </x-card>

        <!-- Update Password Card -->
        <x-card class="bg-white dark:bg-gray-800">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </x-card>

        <!-- Delete Account Card -->
        <x-card class="bg-white dark:bg-gray-800 border border-red-200 dark:border-red-950 bg-red-50/10">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </x-card>
    </div>
</x-app-layout>
