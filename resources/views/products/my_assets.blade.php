<x-app-layout>
    <x-slot name="header">
        My Assigned Assets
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

    <!-- Assigned Items Table -->
    <x-card class="bg-white dark:bg-gray-800" bodyClass="p-0">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-250 dark:divide-gray-700 text-sm">
                <thead class="bg-gray-50/60 dark:bg-gray-800/40 text-gray-500 dark:text-gray-400 font-semibold">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Image</th>
                        <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Asset Tag</th>
                        <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Asset Name</th>
                        <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Category</th>
                        <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Location</th>
                        <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-150 dark:divide-gray-700 bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                    @forelse ($products as $product)
                        <tr class="hover:bg-slate-50 dark:hover:bg-gray-750/30 transition">
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if ($product->image_path)
                                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-10 h-10 object-cover rounded-lg border dark:border-gray-700">
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-400 border dark:border-gray-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-4 font-mono font-bold text-gray-900 dark:text-white">
                                {{ $product->product_code }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-bold text-gray-900 dark:text-white">{{ $product->name }}</div>
                                <div class="text-xs text-gray-400 font-medium">{{ $product->brand }} {{ $product->model }}</div>
                            </td>
                            <td class="px-5 py-4">
                                @if ($product->category)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 dark:bg-slate-700 text-slate-800 dark:text-slate-200">
                                        {{ $product->category->name }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs font-medium">
                                {{ $product->warehouse?->name ?: 'Not Stored' }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold uppercase tracking-wider bg-blue-100 dark:bg-blue-950/40 text-blue-800 dark:text-blue-300">
                                    {{ $product->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-gray-400">
                                No assigned assets found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(is_object($products) && method_exists($products, 'hasPages') && $products->hasPages())
            <div class="px-5 py-4 border-t border-gray-150 dark:border-gray-700">
                {{ $products->links() }}
            </div>
        @endif
    </x-card>
</x-app-layout>
