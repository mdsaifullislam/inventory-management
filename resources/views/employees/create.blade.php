<x-app-layout>
    <x-slot name="header">
        Add Employee
    </x-slot>

    <!-- Error Alerts -->
    @if ($errors->any())
        <x-card class="border-red-200 dark:border-red-900 bg-red-50/50 dark:bg-red-950/20 mb-6" headerClass="text-red-800 dark:text-red-300">
            <x-slot name="header">
                <div class="flex items-center gap-2 font-bold text-red-800 dark:text-red-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <span>Please correct the errors in the form:</span>
                </div>
            </x-slot>
            <ul class="list-disc pl-5 text-sm text-red-750 dark:text-red-400 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-card>
    @endif

    <div class="max-w-2xl">
        <form action="{{ route('employees.store') }}" method="POST">
            @csrf

            <x-card title="Employee Information" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Employee ID</label>
                        <input type="text" name="employee_id" value="[Auto-generated]" readonly class="w-full rounded-xl border border-gray-305 dark:border-gray-750 bg-gray-150 dark:bg-gray-950 text-gray-550 dark:text-gray-400 cursor-not-allowed py-2 px-3 text-sm focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. John Doe" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Department *</label>
                        <input type="text" name="department" value="{{ old('department') }}" placeholder="e.g. Engineering, HR" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Designation / Title *</label>
                        <input type="text" name="designation" value="{{ old('designation') }}" placeholder="e.g. Software Engineer" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="john.doe@company.com" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="e.g. +1 555-0199" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition">
                    </div>
                </div>
                
                <!-- Login Credentials -->
                <div class="border-t border-gray-150 dark:border-gray-700/60 pt-4 mt-6">
                    <h3 class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-4">Login Credentials</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Password *</label>
                            <input type="password" name="password" placeholder="••••••••" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Confirm Password *</label>
                            <input type="password" name="password_confirmation" placeholder="••••••••" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3 border-t border-gray-150 dark:border-gray-700/60 pt-4 mt-6">
                    <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-5 py-2.5 transition shadow-sm">
                        Save Employee
                    </button>
                    <a href="{{ route('employees.index') }}" class="rounded-xl border border-gray-350 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 text-xs font-bold px-5 py-2.5 transition">
                        Cancel
                    </a>
                </div>
            </x-card>
        </form>
    </div>
</x-app-layout>
