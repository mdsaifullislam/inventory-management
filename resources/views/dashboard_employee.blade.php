<x-app-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    <!-- Top Metric Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        
        <!-- Assigned Assets -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5 flex flex-col justify-between h-32 relative overflow-hidden group">
            <div>
                <span class="block text-2xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">My Assigned Assets</span>
                <span class="block text-3xl font-extrabold text-gray-900 dark:text-white mt-1">
                    {{ number_format($assignedCount) }}
                </span>
            </div>
            <div class="flex items-center justify-between border-t border-gray-100 dark:border-gray-700 pt-2 mt-2">
                <a href="{{ route('products.my-assets') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-1">
                    <span>View assigned</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <!-- Icon Background Watermark -->
            <svg class="absolute right-3 top-3 text-slate-100 dark:text-gray-700 w-12 h-12 pointer-events-none opacity-40 group-hover:scale-110 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </svg>
        </div>

        <!-- Requestable Assets -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5 flex flex-col justify-between h-32 relative overflow-hidden group">
            <div>
                <span class="block text-2xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Available to Request</span>
                <span class="block text-3xl font-extrabold text-emerald-600 dark:text-emerald-450 mt-1">
                    {{ number_format($requestableCount) }}
                </span>
            </div>
            <div class="flex items-center justify-between border-t border-gray-100 dark:border-gray-700 pt-2 mt-2">
                <a href="{{ route('products.requestable') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-1">
                    <span>Browse items</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <!-- Icon Background Watermark -->
            <svg class="absolute right-3 top-3 text-emerald-50 dark:text-gray-700 w-12 h-12 pointer-events-none opacity-40 group-hover:scale-110 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <!-- Pending Requests -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5 flex flex-col justify-between h-32 relative overflow-hidden group">
            <div>
                <span class="block text-2xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Pending Requests</span>
                <span class="block text-3xl font-extrabold text-amber-600 dark:text-amber-450 mt-1">
                    {{ number_format($pendingRequestsCount) }}
                </span>
            </div>
            <div class="flex items-center justify-between border-t border-gray-100 dark:border-gray-700 pt-2 mt-2">
                <a href="{{ route('products.my-requests') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-1">
                    <span>View requests</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <!-- Icon Background Watermark -->
            <svg class="absolute right-3 top-3 text-amber-50 dark:text-gray-700 w-12 h-12 pointer-events-none opacity-40 group-hover:scale-110 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <!-- Approved Requests -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5 flex flex-col justify-between h-32 relative overflow-hidden group">
            <div>
                <span class="block text-2xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Approved Requests</span>
                <span class="block text-3xl font-extrabold text-blue-600 dark:text-blue-400 mt-1">
                    {{ number_format($approvedRequestsCount) }}
                </span>
            </div>
            <div class="flex items-center justify-between border-t border-gray-100 dark:border-gray-700 pt-2 mt-2">
                <a href="{{ route('products.my-requests') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-1">
                    <span>View history</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <!-- Icon Background Watermark -->
            <svg class="absolute right-3 top-3 text-blue-50 dark:text-gray-700 w-12 h-12 pointer-events-none opacity-40 group-hover:scale-110 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
        </div>
    </div>

    <!-- Main Content Area: Recent Activity & Status Breakdown -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Recent Requests (Left/Middle) -->
        <div class="lg:col-span-2">
            <x-card title="My Recent Asset Requests" bodyClass="p-0">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-250 dark:divide-gray-700 text-sm">
                        <thead class="bg-gray-50/60 dark:bg-gray-800/40 text-gray-500 dark:text-gray-400 font-semibold">
                            <tr>
                                <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">Date</th>
                                <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">Asset Item</th>
                                <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">Status</th>
                                <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">Notes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-150 dark:divide-gray-700 bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                            @forelse ($recentRequests as $req)
                                <tr class="hover:bg-slate-50 dark:hover:bg-gray-750/30 transition">
                                    <td class="px-5 py-4 whitespace-nowrap text-xs text-gray-400">
                                        {{ $req->created_at->format('M d, Y h:i A') }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="font-semibold text-gray-900 dark:text-white">
                                            {{ $req->product ? $req->product->name : $req->requested_product_name }}
                                        </div>
                                        <span class="block text-2xs text-gray-400 font-mono mt-0.5">
                                            {{ $req->product ? $req->product->product_code : 'UNLISTED' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-2xs font-bold uppercase tracking-wider 
                                            {{ $req->status === 'Approved' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300' : ($req->status === 'Rejected' ? 'bg-red-100 text-red-800 dark:bg-red-950/40 dark:text-red-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950/40 dark:text-amber-300') }}">
                                            {{ $req->status }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-xs text-gray-450 dark:text-gray-400 max-w-xs truncate" title="{{ $req->notes }}">
                                        {{ $req->notes ?: '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-8 text-center text-gray-400">
                                        No recent asset requests found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>

        <!-- Recently Assigned Assets (Right) -->
        <div>
            <x-card title="Recently Assigned Assets" bodyClass="p-0">
                <div class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-gray-800">
                    @forelse ($recentAssigned as $asset)
                        <div class="p-4 flex items-center gap-3 hover:bg-slate-50 dark:hover:bg-gray-750/30 transition">
                            @if ($asset->image_path)
                                <img src="{{ asset('storage/' . $asset->image_path) }}" alt="{{ $asset->name }}" class="w-10 h-10 object-cover rounded-lg border dark:border-gray-700">
                            @else
                                <div class="w-10 h-10 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-400 border dark:border-gray-600 flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-sm text-gray-900 dark:text-white truncate">{{ $asset->name }}</h4>
                                <p class="text-xs text-gray-400 font-mono truncate mt-0.5">{{ $asset->product_code }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-gray-400 text-sm">
                            No assets assigned to you.
                        </div>
                    @endforelse
                </div>
            </x-card>
        </div>

    </div>
</x-app-layout>
