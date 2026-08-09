<x-app-layout>
    <x-slot name="header">
        Inventory Reports
    </x-slot>

    <!-- Top Action Bar -->
    <x-card class="bg-white dark:bg-gray-800">
        <div class="flex items-center justify-between">
            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Export inventory reports and inspect category, location, and item metrics.</span>
            <a href="{{ route('reports.export') }}" class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-bold text-white hover:bg-indigo-700 transition shadow-sm flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Export CSV</span>
            </a>
        </div>
    </x-card>

    <div class="space-y-6">
        <!-- Totals Grid -->
        <div class="grid gap-4 grid-cols-2 lg:grid-cols-4">
            <x-card class="bg-white dark:bg-gray-800">
                <div class="flex flex-col">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-450 dark:text-gray-400 mb-1">Total Products</span>
                    <span class="text-3xl font-extrabold text-gray-900 dark:text-white">{{ $totals['products'] }}</span>
                </div>
            </x-card>
            <x-card class="bg-white dark:bg-gray-800">
                <div class="flex flex-col">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-450 dark:text-gray-400 mb-1">Total Warehouses</span>
                    <span class="text-3xl font-extrabold text-gray-900 dark:text-white">{{ $totals['warehouses'] }}</span>
                </div>
            </x-card>
            <x-card class="bg-white dark:bg-gray-800">
                <div class="flex flex-col">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-450 dark:text-gray-400 mb-1">Total Categories</span>
                    <span class="text-3xl font-extrabold text-gray-900 dark:text-white">{{ $totals['categories'] }}</span>
                </div>
            </x-card>
            <x-card class="bg-white dark:bg-gray-800">
                <div class="flex flex-col">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-450 dark:text-gray-400 mb-1">Total Item Types</span>
                    <span class="text-3xl font-extrabold text-gray-900 dark:text-white">{{ $totals['item_types'] }}</span>
                </div>
            </x-card>
        </div>

        <!-- Breakdown Lists -->
        <div class="grid gap-6 lg:grid-cols-3">
            <x-card title="By Warehouse">
                <ul class="divide-y divide-gray-150 dark:divide-gray-750 text-sm">
                    @forelse ($inventoryByWarehouse as $warehouse)
                        <li class="flex items-center justify-between py-2.5">
                            <span class="font-medium text-gray-700 dark:text-gray-300">{{ $warehouse->name }}</span>
                            <span class="font-bold text-gray-900 dark:text-white bg-slate-100 dark:bg-slate-900 px-2 py-0.5 rounded-lg text-xs">{{ $warehouse->products_count }}</span>
                        </li>
                    @empty
                        <li class="py-4 text-center text-gray-450">No warehouses registered.</li>
                    @endforelse
                </ul>
            </x-card>

            <x-card title="By Category">
                <ul class="divide-y divide-gray-150 dark:divide-gray-750 text-sm">
                    @forelse ($inventoryByCategory as $category)
                        <li class="flex items-center justify-between py-2.5">
                            <span class="font-medium text-gray-700 dark:text-gray-300">{{ $category->name }}</span>
                            <span class="font-bold text-gray-900 dark:text-white bg-slate-100 dark:bg-slate-900 px-2 py-0.5 rounded-lg text-xs">{{ $category->products_count }}</span>
                        </li>
                    @empty
                        <li class="py-4 text-center text-gray-450">No categories registered.</li>
                    @endforelse
                </ul>
            </x-card>

            <x-card title="By Item Type">
                <ul class="divide-y divide-gray-150 dark:divide-gray-750 text-sm">
                    @forelse ($inventoryByItemType as $itemType)
                        <li class="flex items-center justify-between py-2.5">
                            <span class="font-medium text-gray-700 dark:text-gray-300">{{ $itemType->name }}</span>
                            <span class="font-bold text-gray-900 dark:text-white bg-slate-100 dark:bg-slate-900 px-2 py-0.5 rounded-lg text-xs">{{ $itemType->products_count }}</span>
                        </li>
                    @empty
                        <li class="py-4 text-center text-gray-450">No item types registered.</li>
                    @endforelse
                </ul>
            </x-card>
        </div>
    </div>
</x-app-layout>
