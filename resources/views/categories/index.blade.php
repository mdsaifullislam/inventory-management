<x-app-layout>
    <x-slot name="header">
        Categories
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
            <form method="GET" action="{{ route('categories.index') }}" class="flex w-full max-w-md gap-2">
                <div class="relative w-full">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Categories..." class="w-full pl-9 pr-4 py-2 border border-gray-255 dark:border-gray-700 rounded-xl text-sm bg-gray-50 dark:bg-gray-900 text-gray-850 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:focus:ring-blue-600 transition">
                </div>
                <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-xs font-semibold shadow-sm transition">
                    Search
                </button>
                @if(request()->filled('search'))
                    <a href="{{ route('categories.index') }}" class="rounded-xl border border-gray-350 dark:border-gray-700 px-4 py-2 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition flex items-center">
                        Clear
                    </a>
                @endif
            </form>

            <a href="{{ route('categories.create') }}" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-700 transition shadow-sm flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Add Category</span>
            </a>
        </div>
    </x-card>

    <!-- Categories Table -->
    <x-card class="bg-white dark:bg-gray-800" bodyClass="p-0">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-250 dark:divide-gray-750 text-sm">
                <thead class="bg-gray-50/65 dark:bg-gray-800/60 text-gray-500 dark:text-gray-400 font-bold">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">Name</th>
                        <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">Prefix Code</th>
                        <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">Description</th>
                        <th class="px-5 py-3.5 text-right text-xs uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-150 dark:divide-gray-700 bg-white dark:bg-gray-800 text-gray-650 dark:text-gray-300">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-slate-50 dark:hover:bg-gray-750/30 transition">
                            <td class="px-5 py-3.5 font-semibold text-gray-900 dark:text-white">
                                {{ $category->name }}
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-gray-500 dark:text-gray-400 font-bold">
                                {{ $category->prefix ?: '—' }}
                            </td>
                            <td class="px-5 py-3.5 text-gray-700 dark:text-gray-300">
                                {{ $category->description ?: '—' }}
                            </td>
                            <td class="px-5 py-3.5 text-right text-xs font-bold whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2.5">
                                    <a href="{{ route('categories.edit', $category) }}" class="text-amber-600 dark:text-amber-450 hover:underline">Edit</a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Permanently delete this category?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-655 dark:text-red-400 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-sm text-gray-400">
                                <svg class="w-10 h-10 mx-auto text-gray-300 dark:text-gray-700 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                <span>No categories found.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($categories->hasPages())
            <div class="px-5 py-4 border-t border-gray-150 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/40">
                {{ $categories->links() }}
            </div>
        @endif
    </x-card>
</x-app-layout>
