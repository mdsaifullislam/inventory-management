<x-app-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    <!-- Top Metric Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
        
        <!-- Total Assets -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5 flex flex-col justify-between h-32 relative overflow-hidden group">
            <div>
                <span class="block text-2xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Total Assets</span>
                <span class="block text-3xl font-extrabold text-gray-900 dark:text-white mt-1">
                    {{ number_format(\App\Models\Product::count()) }}
                </span>
            </div>
            <div class="flex items-center justify-between border-t border-gray-100 dark:border-gray-700 pt-2 mt-2">
                <a href="{{ route('products.index') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-1">
                    <span>View all</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <!-- Icon Background Watermark -->
            <svg class="absolute right-3 top-3 text-slate-100 dark:text-gray-700 w-12 h-12 pointer-events-none opacity-40 group-hover:scale-110 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </svg>
        </div>

        <!-- Available Assets -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5 flex flex-col justify-between h-32 relative overflow-hidden group">
            <div>
                <span class="block text-2xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Available</span>
                <span class="block text-3xl font-extrabold text-emerald-600 dark:text-emerald-450 mt-1">
                    {{ number_format(\App\Models\Product::where('status', 'Available')->count()) }}
                </span>
            </div>
            <div class="flex items-center justify-between border-t border-gray-100 dark:border-gray-700 pt-2 mt-2">
                <a href="{{ route('products.index', ['status' => 'Available']) }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-1">
                    <span>View available</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <!-- Icon Background Watermark -->
            <svg class="absolute right-3 top-3 text-emerald-50 dark:text-gray-700 w-12 h-12 pointer-events-none opacity-40 group-hover:scale-110 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <!-- Assigned Assets -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5 flex flex-col justify-between h-32 relative overflow-hidden group">
            <div>
                <span class="block text-2xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Assigned</span>
                <span class="block text-3xl font-extrabold text-blue-600 dark:text-blue-400 mt-1">
                    {{ number_format(\App\Models\Product::where('status', 'Assigned')->count()) }}
                </span>
            </div>
            <div class="flex items-center justify-between border-t border-gray-100 dark:border-gray-700 pt-2 mt-2">
                <a href="{{ route('products.index', ['status' => 'Assigned']) }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-1">
                    <span>View assigned</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <!-- Icon Background Watermark -->
            <svg class="absolute right-3 top-3 text-blue-50 dark:text-gray-700 w-12 h-12 pointer-events-none opacity-40 group-hover:scale-110 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </div>

        <!-- Maintenance -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5 flex flex-col justify-between h-32 relative overflow-hidden group">
            <div>
                <span class="block text-2xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">In Maintenance</span>
                <span class="block text-3xl font-extrabold text-amber-600 dark:text-amber-450 mt-1">
                    {{ number_format(\App\Models\Product::where('status', 'Maintenance')->count()) }}
                </span>
            </div>
            <div class="flex items-center justify-between border-t border-gray-100 dark:border-gray-700 pt-2 mt-2">
                <a href="{{ route('products.index', ['status' => 'Maintenance']) }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-1">
                    <span>View maintenance</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <!-- Icon Background Watermark -->
            <svg class="absolute right-3 top-3 text-amber-50 dark:text-gray-700 w-12 h-12 pointer-events-none opacity-40 group-hover:scale-110 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
            </svg>
        </div>

        <!-- Low Stock -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5 flex flex-col justify-between h-32 relative overflow-hidden group">
            <div>
                <span class="block text-2xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Low Stock Alerts</span>
                <span class="block text-3xl font-extrabold text-red-600 dark:text-red-400 mt-1">
                    {{ count($lowStockAlerts) }}
                </span>
            </div>
            <div class="flex items-center justify-between border-t border-gray-100 dark:border-gray-700 pt-2 mt-2">
                <span class="text-2xs text-gray-400">Requires attention</span>
            </div>
            <!-- Icon Background Watermark -->
            <svg class="absolute right-3 top-3 text-red-50 dark:text-gray-700 w-12 h-12 pointer-events-none opacity-40 group-hover:scale-110 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>

        <!-- Retired -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5 flex flex-col justify-between h-32 relative overflow-hidden group">
            <div>
                <span class="block text-2xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Retired/Disposed</span>
                <span class="block text-3xl font-extrabold text-gray-600 dark:text-gray-400 mt-1">
                    {{ number_format(\App\Models\Product::where('status', 'Disposed')->count()) }}
                </span>
            </div>
            <div class="flex items-center justify-between border-t border-gray-100 dark:border-gray-700 pt-2 mt-2">
                <a href="{{ route('products.index', ['status' => 'Disposed']) }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-1">
                    <span>View retired</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <!-- Icon Background Watermark -->
            <svg class="absolute right-3 top-3 text-slate-100 dark:text-gray-700 w-12 h-12 pointer-events-none opacity-40 group-hover:scale-110 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        </div>
    </div>

    <!-- Alert Panel for Low Stock -->
    @if(auth()->check() && auth()->user()->isAdmin() && count($lowStockAlerts) > 0)
        <x-card class="border-red-100 dark:border-red-950/60" headerClass="bg-red-50/50 dark:bg-red-950/20 text-red-800 dark:text-red-300">
            <x-slot name="header">
                <div class="flex items-center gap-2 font-bold text-red-800 dark:text-red-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <span>Inventory Re-order Alerts</span>
                </div>
            </x-slot>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($lowStockAlerts as $alert)
                    <div class="bg-red-50/30 dark:bg-red-950/10 border border-red-100 dark:border-red-900/40 rounded-xl p-4 flex flex-col justify-between">
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white">{{ $alert->name }}</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                Available Stock: <span class="font-bold text-red-600 dark:text-red-400">{{ $alert->available_count }}</span>
                            </p>
                        </div>
                        <div class="mt-3 flex items-center justify-between border-t border-red-100/50 dark:border-red-900/20 pt-2 text-2xs text-gray-450 uppercase tracking-wider font-semibold">
                            <span>Re-order Limit: {{ $alert->reorder_level }}</span>
                            <span>Safety: {{ $alert->safety_stock }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-card>
    @endif

    <!-- Main Content Area: Recent Activity & Status Breakdown Chart -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Recent Activity Column (Left/Middle) -->
        <div class="lg:col-span-2">
            <x-card title="Recent Asset Activity" bodyClass="p-0">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-250 dark:divide-gray-700 text-sm">
                        <thead class="bg-gray-50/60 dark:bg-gray-800/40 text-gray-500 dark:text-gray-400 font-semibold">
                            <tr>
                                <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">Date</th>
                                <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">User</th>
                                <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">Action</th>
                                <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">Asset Item</th>
                                <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">Target / Assignee</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-150 dark:divide-gray-700 bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                            @forelse ($recentActivity as $activity)
                                @php
                                    if ($activity->employee_id) {
                                        $action = 'checkout';
                                        $target = $activity->employee->name;
                                        $targetBadge = 'bg-blue-50 dark:bg-blue-950/30 text-blue-700 dark:text-blue-300 border border-blue-100 dark:border-blue-900';
                                    } else {
                                        $action = ($activity->created_at == $activity->updated_at) ? 'create' : 'update';
                                        $target = 'Warehouse / In Stock';
                                        $targetBadge = 'bg-slate-50 dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800';
                                    }
                                @endphp
                                <tr class="hover:bg-slate-50 dark:hover:bg-gray-750/30 transition">
                                    <td class="px-5 py-4 whitespace-nowrap text-xs text-gray-400">
                                        {{ $activity->updated_at->format('M d, Y h:i A') }}
                                    </td>
                                    <td class="px-5 py-4 font-medium text-gray-900 dark:text-white">
                                        {{ $activity->creator?->name ?? 'System' }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-2xs font-bold uppercase tracking-wider 
                                            {{ $action === 'checkout' ? 'bg-amber-105 text-amber-800 dark:bg-amber-950/40 dark:text-amber-300' : ($action === 'create' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300' : 'bg-slate-100 text-slate-800 dark:bg-slate-700 dark:text-slate-350') }}">
                                            {{ $action }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <a href="{{ route('products.show', $activity) }}" class="font-semibold text-blue-600 dark:text-blue-400 hover:underline">
                                            {{ $activity->name }}
                                        </a>
                                        <span class="block text-2xs text-gray-400 font-mono mt-0.5">{{ $activity->product_code }}</span>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $targetBadge }}">
                                            {{ $target }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-gray-400">
                                        No recent asset activity has been registered.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>

        <!-- Status Breakdown Chart Column (Right) -->
        <div>
            <x-card title="Assets by Status" bodyClass="flex flex-col items-center justify-center space-y-6 min-h-[350px]">
                @php
                    $totalStatusCount = $statusBreakdown->sum('count');
                    
                    $statusColors = [
                        'Available' => '#10b981',   // Emerald
                        'Assigned' => '#3b82f6',    // Blue
                        'Maintenance' => '#f59e0b', // Amber
                        'Damaged' => '#ef4444',     // Red
                        'Disposed' => '#6b7280',    // Gray
                        'In Stock' => '#8b5cf6',    // Purple
                        'Reserved' => '#ec4899',    // Pink
                    ];
                @endphp

                @if ($totalStatusCount > 0)
                    <!-- Donut Chart SVG -->
                    <div class="relative w-44 h-44">
                        <svg viewBox="0 0 36 36" class="w-full h-full transform -rotate-90">
                            <circle cx="18" cy="18" r="15.915" fill="none" stroke="currentColor" class="text-gray-100 dark:text-gray-800" stroke-width="4"></circle>
                            
                            @php
                                $cumulativePercent = 0;
                            @endphp
                            @foreach ($statusBreakdown as $status)
                                @php
                                    $percent = ($status->count / $totalStatusCount) * 100;
                                    $dashArray = "$percent " . (100 - $percent);
                                    $dashOffset = 100 - $cumulativePercent;
                                    $cumulativePercent += $percent;
                                    $color = $statusColors[$status->status] ?? '#9ca3af';
                                @endphp
                                @if ($percent > 0)
                                    <circle cx="18" cy="18" r="15.915" fill="none" stroke="{{ $color }}" stroke-width="4.1" stroke-dasharray="{{ $dashArray }}" stroke-dashoffset="{{ $dashOffset }}"></circle>
                                @endif
                            @endforeach
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span class="text-3xl font-extrabold text-gray-900 dark:text-white">{{ $totalStatusCount }}</span>
                            <span class="text-2xs uppercase font-bold text-gray-400 dark:text-gray-500 tracking-wider mt-0.5">Assets</span>
                        </div>
                    </div>

                    <!-- Chart Legend List -->
                    <div class="w-full space-y-2">
                        @foreach ($statusBreakdown as $status)
                            @php
                                $percent = ($status->count / $totalStatusCount) * 100;
                                $color = $statusColors[$status->status] ?? '#9ca3af';
                            @endphp
                            <div class="flex items-center justify-between text-xs">
                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full" style="background-color: {{ $color }};"></span>
                                    <span class="text-gray-600 dark:text-gray-300 font-semibold">{{ $status->status }}</span>
                                </div>
                                <div class="text-gray-450 dark:text-gray-400 font-mono text-2xs">
                                    {{ $status->count }} ({{ number_format($percent, 1) }}%)
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-10 text-gray-400">
                        <svg class="w-12 h-12 mx-auto text-gray-350 dark:text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 3.055A9.003 9.003 0 1020.945 13H11V3.055z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                        </svg>
                        <p class="text-sm">No asset status data found.</p>
                    </div>
                @endif
            </x-card>
        </div>

    </div>
</x-app-layout>
