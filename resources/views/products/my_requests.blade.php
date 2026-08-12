<x-app-layout>
    <x-slot name="header">
        My Asset Requests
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

    <!-- Requests Table -->
    <x-card class="bg-white dark:bg-gray-800" bodyClass="p-0">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-250 dark:divide-gray-700 text-sm">
                <thead class="bg-gray-50/60 dark:bg-gray-800/40 text-gray-500 dark:text-gray-400 font-semibold">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Requested Date</th>
                        <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Asset Tag</th>
                        <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Asset Name</th>
                        <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Category</th>
                        <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Status</th>
                        <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Notes / Justification</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-150 dark:divide-gray-700 bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                    @forelse ($requests as $req)
                        <tr class="hover:bg-slate-50 dark:hover:bg-gray-750/30 transition">
                            <td class="px-5 py-4 whitespace-nowrap text-xs text-gray-400">
                                {{ $req->created_at->format('M d, Y h:i A') }}
                            </td>
                            <td class="px-5 py-4 font-mono font-bold text-gray-900 dark:text-white">
                                @if($req->product)
                                    {{ $req->product->product_code }}
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold uppercase tracking-wider bg-purple-100 dark:bg-purple-950/40 text-purple-800 dark:text-purple-300">
                                        unlisted
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 font-bold text-gray-900 dark:text-white">
                                @if($req->product)
                                    {{ $req->product->name }}
                                    @if ($req->product->is_consumable)
                                        <span class="block text-xs text-gray-500 dark:text-gray-450 font-normal mt-0.5">Qty: {{ $req->requested_quantity }}</span>
                                    @endif
                                @else
                                    {{ $req->requested_product_name }}
                                    <span class="block text-xs text-gray-500 dark:text-gray-450 font-normal mt-0.5">Qty: {{ $req->requested_quantity }}</span>
                                    @if($req->requested_product_description)
                                        <div class="text-xs text-gray-405 dark:text-gray-400 font-medium mt-1 font-sans italic border-l-2 border-purple-300 pl-2">
                                            {{ $req->requested_product_description }}
                                        </div>
                                    @endif
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                @if ($req->product && $req->product->category)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 dark:bg-slate-700 text-slate-800 dark:text-slate-200">
                                        {{ $req->product->category->name }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider
                                    {{ $req->status === 'Approved' ? 'bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-300' : ($req->status === 'Rejected' ? 'bg-red-100 dark:bg-red-950/40 text-red-800 dark:text-red-300' : 'bg-amber-100 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300') }}">
                                    {{ $req->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-450 dark:text-gray-400 max-w-xs truncate" title="{{ $req->notes }}">
                                {{ $req->notes ?: '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-gray-400">
                                You have not submitted any asset requests.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($requests->hasPages())
            <div class="px-5 py-4 border-t border-gray-150 dark:border-gray-700">
                {{ $requests->links() }}
            </div>
        @endif
    </x-card>
</x-app-layout>
