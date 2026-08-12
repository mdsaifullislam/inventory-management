<x-app-layout>
    <x-slot name="header">
        Assets (Products)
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

    <!-- Search & Advanced Filters Bar -->
    <x-card class="bg-white dark:bg-gray-800">
        <form method="GET" action="{{ route('products.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search input -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Search Query</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Tag, Name, Brand, Model, Serial..." class="w-full pl-9 pr-4 py-2 border border-gray-205 dark:border-gray-700 rounded-xl text-sm bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:focus:ring-blue-600 transition">
                    </div>
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Asset Status</label>
                    <select name="status" class="w-full border border-gray-205 dark:border-gray-700 rounded-xl text-sm bg-gray-50 dark:bg-gray-900 text-gray-850 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-600 focus:border-transparent transition py-2 px-3">
                        <option value="">All Statuses</option>
                        @foreach(['Available', 'Assigned', 'Maintenance', 'Damaged', 'Disposed', 'In Stock', 'Reserved'] as $st)
                            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Warehouse/Location Filter -->
                <div>
                    <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Location</label>
                    <select name="warehouse_id" class="w-full border border-gray-205 dark:border-gray-700 rounded-xl text-sm bg-gray-50 dark:bg-gray-900 text-gray-850 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-600 focus:border-transparent transition py-2 px-3">
                        <option value="">All Locations</option>
                        @foreach ($warehouses as $wh)
                            <option value="{{ $wh->id }}" {{ request('warehouse_id') == $wh->id ? 'selected' : '' }}>{{ $wh->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Category Filter Pills -->
            <div class="border-t border-gray-100 dark:border-gray-700/60 pt-4">
                <span class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Category Filter</span>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('products.index', request()->except('category_id')) }}" 
                       class="rounded-full px-3.5 py-1.5 text-xs font-semibold border transition {{ !request()->filled('category_id') ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 border-gray-200 dark:border-gray-700 hover:bg-gray-200 dark:hover:bg-gray-700' }}">
                        All Categories
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('products.index', array_merge(request()->except('page'), ['category_id' => $cat->id])) }}" 
                           class="rounded-full px-3.5 py-1.5 text-xs font-semibold border transition {{ request('category_id') == $cat->id ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 border-gray-200 dark:border-gray-700 hover:bg-gray-200 dark:hover:bg-gray-700' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Actions row -->
            <div class="flex justify-between items-center border-t border-gray-100 dark:border-gray-700/60 pt-4">
                <div class="flex items-center gap-2">
                    <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700 transition shadow-sm">
                        Apply Filters
                    </button>
                    @if(request()->anyFilled(['search', 'status', 'warehouse_id', 'category_id']))
                        <a href="{{ route('products.index') }}" class="rounded-xl border border-gray-350 dark:border-gray-700 px-4 py-2 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                            Clear Filters
                        </a>
                    @endif
                </div>

                <!-- Add Product Link -->
                <a href="{{ route('products.create') }}" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-700 transition shadow-sm flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>New Asset</span>
                </a>
            </div>
        </form>
    </x-card>

    <!-- Asset Table Panel -->
    <x-card class="bg-white dark:bg-gray-800" bodyClass="p-0">
        
        <!-- Bulk Actions Panel (Mock) -->
        <div class="px-5 py-3 border-b border-gray-150 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/40 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <select id="bulk_action" class="border border-gray-300 dark:border-gray-700 rounded-lg text-xs bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-300 py-1.5 px-3 focus:outline-none">
                    <option value="">Bulk Actions</option>
                    <option value="checkout">Check Out Selected</option>
                    <option value="checkin">Check In Selected</option>
                    <option value="delete">Delete Selected</option>
                </select>
                <button type="button" onclick="alert('Bulk actions will apply to checked assets.')" class="rounded-lg bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 px-3 py-1.5 text-xs font-semibold transition">
                    Go
                </button>
            </div>
            <span class="text-2xs text-gray-400 font-semibold uppercase">Total items: {{ $products->total() }}</span>
        </div>

        <!-- Table Container -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-250 dark:divide-gray-750 text-sm">
                <thead class="bg-gray-50/65 dark:bg-gray-800/60 text-gray-500 dark:text-gray-400 font-bold">
                    <tr>
                        <th class="px-5 py-3.5 text-left w-10">
                            <input type="checkbox" id="selectAllCheckbox" class="rounded border-gray-350 text-blue-600 focus:ring-blue-500 dark:bg-gray-900 dark:border-gray-700" onclick="toggleSelectAll(this)">
                        </th>
                        <!-- Asset Tag / Code Column Header -->
                        <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'product_code', 'sort_dir' => request('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-1 hover:text-gray-700 dark:hover:text-white">
                                <span>Asset Tag</span>
                                @if(request('sort_by') === 'product_code')
                                    <span class="text-blue-500">{{ request('sort_dir') === 'asc' ? '▲' : '▼' }}</span>
                                @endif
                            </a>
                        </th>
                        <!-- Name Column Header -->
                        <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'name', 'sort_dir' => request('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-1 hover:text-gray-700 dark:hover:text-white">
                                <span>Asset Name</span>
                                @if(request('sort_by') === 'name')
                                    <span class="text-blue-500">{{ request('sort_dir') === 'asc' ? '▲' : '▼' }}</span>
                                @endif
                            </a>
                        </th>
                        <!-- Category Column Header -->
                        <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'category_id', 'sort_dir' => request('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-1 hover:text-gray-700 dark:hover:text-white">
                                <span>Category</span>
                                @if(request('sort_by') === 'category_id')
                                    <span class="text-blue-500">{{ request('sort_dir') === 'asc' ? '▲' : '▼' }}</span>
                                @endif
                            </a>
                        </th>
                        <!-- Model Column Header -->
                        <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'model', 'sort_dir' => request('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-1 hover:text-gray-700 dark:hover:text-white">
                                <span>Model</span>
                                @if(request('sort_by') === 'model')
                                    <span class="text-blue-500">{{ request('sort_dir') === 'asc' ? '▲' : '▼' }}</span>
                                @endif
                            </a>
                        </th>
                        <!-- Serial Column Header -->
                        <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'serial_number', 'sort_dir' => request('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-1 hover:text-gray-700 dark:hover:text-white">
                                <span>Serial Number</span>
                                @if(request('sort_by') === 'serial_number')
                                    <span class="text-blue-500">{{ request('sort_dir') === 'asc' ? '▲' : '▼' }}</span>
                                @endif
                            </a>
                        </th>
                        <!-- Assigned To Column Header -->
                        <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">
                            <span>Assigned To</span>
                        </th>
                        <!-- Location Column Header -->
                        <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'warehouse_id', 'sort_dir' => request('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-1 hover:text-gray-700 dark:hover:text-white">
                                <span>Location</span>
                                @if(request('sort_by') === 'warehouse_id')
                                    <span class="text-blue-500">{{ request('sort_dir') === 'asc' ? '▲' : '▼' }}</span>
                                @endif
                            </a>
                        </th>
                        <!-- Status Column Header -->
                        <th class="px-5 py-3.5 text-left text-xs uppercase tracking-wider">
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'status', 'sort_dir' => request('sort_dir') === 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-1 hover:text-gray-700 dark:hover:text-white">
                                <span>Status</span>
                                @if(request('sort_by') === 'status')
                                    <span class="text-blue-500">{{ request('sort_dir') === 'asc' ? '▲' : '▼' }}</span>
                                @endif
                            </a>
                        </th>
                        <th class="px-5 py-3.5 text-right text-xs uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-150 dark:divide-gray-700 bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                    @forelse ($products as $product)
                        <tr class="hover:bg-slate-50 dark:hover:bg-gray-750/30 transition">
                            <td class="px-5 py-3.5">
                                <input type="checkbox" name="selected_assets[]" value="{{ $product->id }}" class="asset-checkbox rounded border-gray-350 text-blue-600 focus:ring-blue-500 dark:bg-gray-900 dark:border-gray-700">
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-gray-500 dark:text-gray-400 font-semibold whitespace-nowrap">
                                {{ $product->product_code }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <!-- Image Thumbnail -->
                                    <div class="w-8 h-8 rounded-lg bg-gray-100 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 flex-shrink-0 flex items-center justify-center overflow-hidden">
                                        @if($product->image_path)
                                            <img src="{{ asset('storage/' . $product->image_path) }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        @endif
                                    </div>
                                    <div>
                                        <a href="{{ route('products.show', $product) }}" class="font-bold text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 hover:underline">
                                            {{ $product->name }}
                                        </a>
                                        @if($product->is_consumable)
                                            <span class="text-xs text-gray-500 dark:text-gray-400 block font-normal">Qty: {{ $product->quantity }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="rounded-lg bg-blue-50 dark:bg-blue-950/30 text-blue-750 dark:text-blue-300 border border-blue-100 dark:border-blue-900/60 px-2 py-0.5 text-xs font-semibold">
                                    {{ $product->category?->name ?? '—' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                {{ $product->brand ?: '—' }} • {{ $product->model ?: '—' }}
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                {{ $product->serial_number ?: '—' }}
                            </td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('products.assign', $product) }}" method="POST" class="inline-block flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    @php
                                        $isRestricted = auth()->check() && auth()->user()->isEmployee() && ($product->available_stock_count <= ($product->safety_stock ?? 10));
                                    @endphp
                                    <select name="employee_id" onchange="this.form.submit()" 
                                            class="rounded-xl border border-gray-250 dark:border-gray-700 px-2.5 py-1 text-xs bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:focus:ring-blue-600 focus:border-transparent transition {{ $isRestricted ? 'bg-gray-150 text-gray-400 cursor-not-allowed' : '' }}"
                                            {{ $isRestricted ? 'disabled' : '' }}>
                                        <option value="">Unassigned</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->id }}" {{ $product->employee_id == $employee->id ? 'selected' : '' }}>
                                                {{ $employee->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if($isRestricted)
                                        <span class="text-3xs text-gray-400 block" style="font-size: 0.65rem;">Admin only</span>
                                    @endif
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                {{ $product->warehouse?->name ?? '—' }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <x-badge :status="$product->status" />
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right text-xs font-semibold">
                                <div class="flex items-center justify-end gap-2.5">
                                    <a href="{{ route('products.show', $product) }}" class="text-blue-600 dark:text-blue-450 hover:underline">Details</a>
                                    <a href="{{ route('products.edit', $product) }}" class="text-amber-600 dark:text-amber-450 hover:underline">Edit</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Permanently delete this asset?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 dark:text-red-400 hover:underline" {{ $product->employee_id ? 'disabled title="Cannot delete checked-out asset" class="opacity-50 cursor-not-allowed text-gray-400"' : '' }}>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-5 py-10 text-center text-sm text-gray-400">
                                <svg class="w-10 h-10 mx-auto text-gray-300 dark:text-gray-700 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 11m8 4V4m0 11L4 11m8 4v10l8-4"/></svg>
                                <span class="block">No assets found matching the filter criteria.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Section -->
        @if ($products->hasPages())
            <div class="px-5 py-4 border-t border-gray-150 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/40">
                {{ $products->links() }}
            </div>
        @endif

    </x-card>

    <!-- Javascript for Checkboxes -->
    <script>
        function toggleSelectAll(master) {
            const checkboxes = document.querySelectorAll('.asset-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = master.checked;
            });
        }
    </script>
</x-app-layout>
