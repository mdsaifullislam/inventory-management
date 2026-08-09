<x-app-layout>
    <x-slot name="header">
        Edit Warehouse / Location: {{ $warehouse->name }}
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
        <form action="{{ route('warehouses.update', $warehouse) }}" method="POST">
            @csrf
            @method('PUT')

            <x-card title="Warehouse Information" class="space-y-4">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Warehouse Code</label>
                        <input type="text" name="code" value="{{ old('code', $warehouse->code) }}" readonly class="w-full rounded-xl border border-gray-305 dark:border-gray-750 bg-gray-150 dark:bg-gray-950 text-gray-550 dark:text-gray-400 cursor-not-allowed py-2 px-3 text-sm focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Warehouse Name *</label>
                        <input type="text" name="name" value="{{ old('name', $warehouse->name) }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Location Address *</label>
                        <input type="text" name="location" value="{{ old('location', $warehouse->location) }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Description</label>
                        <textarea name="description" rows="3" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition">{{ old('description', $warehouse->description) }}</textarea>
                    </div>
                </div>

                <div class="flex items-center gap-3 border-t border-gray-100 dark:border-gray-700/60 pt-4 mt-6">
                    <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-5 py-2.5 transition shadow-sm">
                        Update Warehouse
                    </button>
                    <a href="{{ route('warehouses.index') }}" class="rounded-xl border border-gray-350 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 text-xs font-bold px-5 py-2.5 transition">
                        Cancel
                    </a>
                </div>
            </x-card>
        </form>
    </div>
</x-app-layout>