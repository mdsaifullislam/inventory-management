<x-app-layout>
    <x-slot name="header">
        Employees
    </x-slot>

    <!-- Success & Error Alerts -->
    <div class="space-y-4">
        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif
        @if (session('error'))
            <x-alert type="error" :message="session('error')" />
        @endif
    </div>

    <!-- Search / Filter Bar -->
    <x-card class="bg-white dark:bg-gray-800">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <form method="GET" action="{{ route('employees.index') }}" class="flex w-full max-w-md gap-2">
                <div class="relative w-full">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ID, Name, Department, Designation..." class="w-full pl-9 pr-4 py-2 border border-gray-250 dark:border-gray-700 rounded-xl text-sm bg-gray-50 dark:bg-gray-900 text-gray-850 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:focus:ring-blue-600 transition">
                </div>
                <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-xs font-semibold shadow-sm transition">
                    Search
                </button>
                @if(request()->filled('search'))
                    <a href="{{ route('employees.index') }}" class="rounded-xl border border-gray-350 dark:border-gray-700 px-4 py-2 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition flex items-center">
                        Clear
                    </a>
                @endif
            </form>

            <a href="{{ route('employees.create') }}" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-700 transition shadow-sm flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Add Employee</span>
            </a>
        </div>
    </x-card>

    <!-- Employees Table -->
    <x-card class="bg-white dark:bg-gray-800" bodyClass="p-0">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-250 dark:divide-gray-750 text-sm">
                <thead class="bg-gray-50/65 dark:bg-gray-800/60 text-gray-500 dark:text-gray-400 font-bold">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">Employee ID</th>
                        <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">Name</th>
                        <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">Department</th>
                        <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">Designation</th>
                        <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">Email</th>
                        <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">Phone</th>
                        <th class="px-5 py-3.5 text-right text-xs uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-150 dark:divide-gray-700 bg-white dark:bg-gray-800 text-gray-650 dark:text-gray-300">
                    @forelse ($employees as $employee)
                        <tr class="hover:bg-slate-50 dark:hover:bg-gray-750/30 transition">
                            <td class="px-5 py-3.5 font-mono text-xs text-gray-500 dark:text-gray-400 font-bold whitespace-nowrap">
                                {{ $employee->employee_id }}
                            </td>
                            <td class="px-5 py-3.5 font-semibold text-gray-900 dark:text-white">
                                <a href="{{ route('employees.edit', $employee) }}" class="hover:text-blue-600 dark:hover:text-blue-400 hover:underline transition">
                                    {{ $employee->name }}
                                </a>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="rounded-lg bg-blue-50 dark:bg-blue-950/30 text-blue-750 dark:text-blue-300 border border-blue-100 dark:border-blue-900/60 px-2.5 py-0.5 text-xs font-semibold">
                                    {{ $employee->department }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-gray-700 dark:text-gray-300">
                                {{ $employee->designation }}
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs whitespace-nowrap">
                                {{ $employee->email }}
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                {{ $employee->phone ?? '—' }}
                            </td>
                            <td class="px-5 py-3.5 text-right text-xs font-bold whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2.5">
                                    <a href="{{ route('employees.edit', $employee) }}" class="text-amber-600 dark:text-amber-450 hover:underline">Edit</a>
                                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="inline" onsubmit="return confirm('Permanently delete this employee?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-650 dark:text-red-400 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-sm text-gray-400">
                                <svg class="w-10 h-10 mx-auto text-gray-300 dark:text-gray-700 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <span>No employees found.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($employees->hasPages())
            <div class="px-5 py-4 border-t border-gray-150 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/40">
                {{ $employees->links() }}
            </div>
        @endif
    </x-card>
</x-app-layout>
