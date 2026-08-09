<x-app-layout>
    <x-slot name="header">
        Item Types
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

    <!-- Top Action Bar -->
    <x-card class="bg-white dark:bg-gray-800">
        <div class="flex items-center justify-between">
            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Classify assets and product categories with specific code prefixes.</span>
            <a href="{{ route('item-types.create') }}" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-700 transition shadow-sm flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Add Item Type</span>
            </a>
        </div>
    </x-card>

    <!-- Item Types Table -->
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
                    @forelse ($itemTypes as $itemType)
                        <tr class="hover:bg-slate-50 dark:hover:bg-gray-750/30 transition">
                            <td class="px-5 py-3.5 font-semibold text-gray-900 dark:text-white font-medium">
                                {{ $itemType->name }}
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-gray-500 dark:text-gray-400 font-bold">
                                {{ $itemType->prefix ?: '—' }}
                            </td>
                            <td class="px-5 py-3.5 text-gray-700 dark:text-gray-300">
                                {{ $itemType->description ?: '—' }}
                            </td>
                            <td class="px-5 py-3.5 text-right text-xs font-bold whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2.5">
                                    <a href="{{ route('item-types.edit', $itemType) }}" class="text-amber-600 dark:text-amber-450 hover:underline">Edit</a>
                                    <form action="{{ route('item-types.destroy', $itemType) }}" method="POST" class="inline" onsubmit="return confirm('Permanently delete this item type?');">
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
                                <svg class="w-10 h-10 mx-auto text-gray-300 dark:text-gray-700 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                                <span>No item types found.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</x-app-layout>
