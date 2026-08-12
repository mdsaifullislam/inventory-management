<x-app-layout>
    <x-slot name="header">
        Asset details: {{ $product->name }}
    </x-slot>

    <!-- Page Alerts -->
    <div class="space-y-4">
        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif
        @if (session('error'))
            <x-alert type="error" :message="session('error')" />
        @endif
    </div>

    @php
        $isLicense = $product->category && (
            str_contains(strtolower($product->category->name), 'licence') || 
            str_contains(strtolower($product->category->name), 'license')
        );
        $customFields = $product->custom_fields ?: [];
    @endphp

    <!-- Top Summary bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 p-6 rounded-xl shadow-sm"
         x-data="{ 
             showCheckout: false, 
             showCheckin: false, 
             showTransfer: false, 
             showStatus: false, 
             showDelete: false,
             statusToSet: ''
         }">
        
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-xl bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 flex items-center justify-center border border-blue-100 dark:border-blue-900/60 shadow-sm flex-shrink-0">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-xl font-extrabold text-gray-900 dark:text-white">{{ $product->name }}</h2>
                    <x-badge :status="$product->status" />
                </div>
                <p class="text-xs font-mono text-gray-400 dark:text-gray-500 uppercase tracking-wider mt-1">Asset Tag: <span class="font-semibold text-gray-750 dark:text-gray-300">{{ $product->product_code }}</span></p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap items-center gap-2">
            <!-- Checkout/Checkin button -->
            @if ($product->employee)
                <button @click="showCheckin = true" class="rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold px-4 py-2 transition shadow-sm">
                    Check In
                </button>
                <button @click="showTransfer = true" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4 py-2 transition shadow-sm">
                    Transfer
                </button>
            @else
                <button @click="showCheckout = true" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4 py-2 transition shadow-sm">
                    Check Out
                </button>
            @endif

            <!-- Edit Asset -->
            <a href="{{ route('products.edit', $product) }}" class="rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 text-xs font-bold px-4 py-2 transition shadow-sm">
                Edit
            </a>

            <!-- Status Changing Actions Dropdown -->
            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                <button @click="open = !open" class="rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 text-xs font-bold px-4 py-2 transition shadow-sm flex items-center gap-1">
                    <span>Change Status</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" class="absolute right-0 mt-1.5 w-44 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-lg py-1 z-30 text-xs" style="display: none;">
                    <button @click="statusToSet = 'Maintenance'; showStatus = true; open = false" class="w-full text-left px-4 py-2 hover:bg-gray-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200">Set to Maintenance</button>
                    <button @click="statusToSet = 'Available'; showStatus = true; open = false" class="w-full text-left px-4 py-2 hover:bg-gray-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200">Set to Available</button>
                    <button @click="statusToSet = 'Disposed'; showStatus = true; open = false" class="w-full text-left px-4 py-2 hover:bg-gray-50 dark:hover:bg-gray-700 text-red-600 dark:text-red-400">Retire / Dispose</button>
                </div>
            </div>

            <!-- Print Actions -->
            <button onclick="window.print()" class="rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 text-xs font-bold px-4 py-2 transition shadow-sm">
                Print Label
            </button>

            <!-- Delete Asset button -->
            <button @click="showDelete = true" class="rounded-xl border border-red-200 hover:bg-red-50 dark:border-red-900 dark:hover:bg-red-950/20 text-red-600 dark:text-red-450 text-xs font-bold px-4 py-2 transition">
                Delete
            </button>

            <!-- CHECKOUT MODAL -->
            <div x-show="showCheckout" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" style="display: none;">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-md w-full border border-gray-250 dark:border-gray-700 overflow-hidden" @click.outside="showCheckout = false">
                    <div class="px-6 py-4 border-b border-gray-150 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/40 font-bold text-gray-900 dark:text-white">
                        Check Out Asset
                    </div>
                    <form action="{{ route('products.assign', $product) }}" method="POST" class="p-6 space-y-4">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-1.5">Assign Employee</label>
                            <select name="employee_id" required class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white">
                                <option value="">Select Employee...</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}">{{ $employee->name }} ({{ $employee->employee_id }})</option>
                                @endforeach
                            </select>
                        </div>
                        @if ($product->is_consumable)
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-1.5">Quantity to Assign (Available: {{ $product->quantity }})</label>
                                <input type="number" name="assign_quantity" min="1" max="{{ $product->quantity }}" value="1" required class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white">
                            </div>
                        @endif
                        <div class="flex justify-end gap-2 border-t border-gray-100 dark:border-gray-700/60 pt-4 mt-2">
                            <button type="button" @click="showCheckout = false" class="rounded-xl border border-gray-350 dark:border-gray-700 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</button>
                            <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-xs font-semibold shadow-sm">Check Out</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- CHECKIN MODAL -->
            <div x-show="showCheckin" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" style="display: none;">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-md w-full border border-gray-250 dark:border-gray-700 overflow-hidden" @click.outside="showCheckin = false">
                    <div class="px-6 py-4 border-b border-gray-150 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/40 font-bold text-gray-900 dark:text-white">
                        Check In Asset
                    </div>
                    <form action="{{ route('products.assign', $product) }}" method="POST" class="p-6 space-y-4">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="employee_id" value="">
                        <p class="text-sm text-gray-600 dark:text-gray-350">Are you sure you want to check in this asset from <span class="font-bold text-gray-900 dark:text-white">{{ $product->employee?->name }}</span>? It will return to warehouse stock.</p>
                        <div class="flex justify-end gap-2 border-t border-gray-100 dark:border-gray-700/60 pt-4">
                            <button type="button" @click="showCheckin = false" class="rounded-xl border border-gray-350 dark:border-gray-700 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</button>
                            <button type="submit" class="rounded-xl bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 text-xs font-semibold shadow-sm">Confirm Check In</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- TRANSFER MODAL -->
            <div x-show="showTransfer" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" style="display: none;">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-md w-full border border-gray-250 dark:border-gray-700 overflow-hidden" @click.outside="showTransfer = false">
                    <div class="px-6 py-4 border-b border-gray-150 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/40 font-bold text-gray-900 dark:text-white">
                        Transfer Asset
                    </div>
                    <form action="{{ route('products.assign', $product) }}" method="POST" class="p-6 space-y-4">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-1.5">Transfer to Employee</label>
                            <select name="employee_id" required class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white">
                                <option value="">Select Employee...</option>
                                @foreach ($employees as $employee)
                                    @if ($product->employee_id != $employee->id)
                                        <option value="{{ $employee->id }}">{{ $employee->name }} ({{ $employee->employee_id }})</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <p class="text-2xs text-gray-400">Currently assigned to: {{ $product->employee?->name }}</p>
                        <div class="flex justify-end gap-2 border-t border-gray-100 dark:border-gray-700/60 pt-4 mt-2">
                            <button type="button" @click="showTransfer = false" class="rounded-xl border border-gray-350 dark:border-gray-700 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</button>
                            <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-xs font-semibold shadow-sm">Transfer</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- STATUS CHANGING MODAL (MAINTENANCE/RETIRE) -->
            <div x-show="showStatus" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" style="display: none;">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-md w-full border border-gray-250 dark:border-gray-700 overflow-hidden" @click.outside="showStatus = false">
                    <div class="px-6 py-4 border-b border-gray-150 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/40 font-bold text-gray-900 dark:text-white">
                        Change Status: <span x-text="statusToSet"></span>
                    </div>
                    <form action="{{ route('products.update', $product) }}" method="POST" class="p-6 space-y-4">
                        @csrf
                        @method('PUT')
                        <!-- Hidden required fields to pass validation -->
                        <input type="hidden" name="name" value="{{ $product->name }}">
                        <input type="hidden" name="brand" value="{{ $product->brand }}">
                        <input type="hidden" name="model" value="{{ $product->model }}">
                        <input type="hidden" name="category_id" value="{{ $product->category_id }}">
                        <input type="hidden" name="warehouse_id" value="{{ $product->warehouse_id }}">
                        <input type="hidden" name="item_type_id" value="{{ $product->item_type_id }}">
                        <input type="hidden" name="status" :value="statusToSet">

                        <p class="text-sm text-gray-600 dark:text-gray-350">Confirm changing the asset status of <span class="font-bold text-gray-900 dark:text-white">{{ $product->name }}</span> to <span class="font-bold text-blue-600 dark:text-blue-400" x-text="statusToSet"></span>.</p>
                        <div class="flex justify-end gap-2 border-t border-gray-100 dark:border-gray-700/60 pt-4">
                            <button type="button" @click="showStatus = false" class="rounded-xl border border-gray-350 dark:border-gray-700 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</button>
                            <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-xs font-semibold shadow-sm">Update Status</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- DELETE CONFIRMATION MODAL -->
            <div x-show="showDelete" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" style="display: none;">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-md w-full border border-gray-250 dark:border-gray-700 overflow-hidden" @click.outside="showDelete = false">
                    <div class="px-6 py-4 border-b border-gray-150 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/40 font-bold text-red-655 dark:text-red-400">
                        Confirm Delete Asset
                    </div>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="p-6 space-y-4">
                        @csrf
                        @method('DELETE')
                        <p class="text-sm text-gray-650 dark:text-gray-350">This action is permanent and cannot be undone. Are you sure you want to delete <span class="font-bold text-gray-900 dark:text-white">{{ $product->name }}</span>?</p>
                        <div class="flex justify-end gap-2 border-t border-gray-100 dark:border-gray-700/60 pt-4">
                            <button type="button" @click="showDelete = false" class="rounded-xl border border-gray-350 dark:border-gray-700 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</button>
                            <button type="submit" class="rounded-xl bg-red-600 hover:bg-red-700 text-white px-4 py-2 text-xs font-semibold shadow-sm">Delete Permanently</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>

    </div>

    <!-- Main details panel -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left 2 Cols: Details -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Basic info -->
            <x-card title="Basic Asset Information">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4 text-sm">
                    <div>
                        <span class="block text-2xs font-bold text-gray-400 uppercase tracking-wider">Asset Tag</span>
                        <span class="font-mono font-bold text-gray-900 dark:text-white bg-slate-50 dark:bg-gray-950 px-2.5 py-1 border border-gray-200 dark:border-gray-800 rounded-lg inline-block mt-1.5">{{ $product->product_code }}</span>
                    </div>
                    <div>
                        <span class="block text-2xs font-bold text-gray-400 uppercase tracking-wider">Asset Name</span>
                        <span class="text-gray-900 dark:text-white font-semibold block mt-1.5">{{ $product->name }}</span>
                    </div>
                    @if ($product->is_consumable)
                    <div>
                        <span class="block text-2xs font-bold text-gray-400 uppercase tracking-wider">Stock Quantity</span>
                        <span class="text-gray-900 dark:text-white font-bold block mt-1.5">{{ $product->quantity }}</span>
                    </div>
                    @endif
                    <div>
                        <span class="block text-2xs font-bold text-gray-400 uppercase tracking-wider">Category</span>
                        <span class="block mt-1.5">
                            <x-badge status="Assigned" class="bg-blue-50 dark:bg-blue-950/30 text-blue-750 dark:text-blue-300 border-blue-150 dark:border-blue-900/60">{{ $product->category?->name ?? '—' }}</x-badge>
                        </span>
                    </div>
                    @if (!$isLicense)
                    <div>
                        <span class="block text-2xs font-bold text-gray-400 uppercase tracking-wider">Manufacturer / Brand</span>
                        <span class="text-gray-900 dark:text-white font-semibold block mt-1.5">{{ $product->brand ?: '—' }}</span>
                    </div>
                    <div>
                        <span class="block text-2xs font-bold text-gray-400 uppercase tracking-wider">Model Name</span>
                        <span class="text-gray-900 dark:text-white font-semibold block mt-1.5">{{ $product->model ?: '—' }}</span>
                    </div>
                    <div>
                        <span class="block text-2xs font-bold text-gray-400 uppercase tracking-wider">Serial Number</span>
                        <span class="font-mono text-gray-900 dark:text-white font-semibold block mt-1.5">{{ $product->serial_number ?: '—' }}</span>
                    </div>
                    @endif
                </div>
                
                @if ($product->description)
                    <div class="border-t border-gray-100 dark:border-gray-700/60 pt-4 mt-5">
                        <span class="block text-2xs font-bold text-gray-400 uppercase tracking-wider mb-2">Description / Notes</span>
                        <p class="text-gray-700 dark:text-gray-300 bg-slate-50 dark:bg-gray-950 p-4 rounded-xl border border-gray-200 dark:border-gray-800 text-sm whitespace-pre-line leading-relaxed">{{ $product->description }}</p>
                    </div>
                @endif
            </x-card>

            <!-- Purchase Information & Warranty -->
            <x-card title="Purchase & Financial Details">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-x-6 gap-y-4 text-sm">
                    <div>
                        <span class="block text-2xs font-bold text-gray-400 uppercase tracking-wider">Supplier</span>
                        <span class="text-gray-900 dark:text-white font-semibold block mt-1.5">{{ $customFields['supplier'] ?? 'System Supplier Ltd.' }}</span>
                    </div>
                    <div>
                        <span class="block text-2xs font-bold text-gray-400 uppercase tracking-wider">Purchase Date</span>
                        <span class="text-gray-900 dark:text-white font-semibold block mt-1.5">
                            {{ $product->purchase_date ? \Illuminate\Support\Carbon::parse($product->purchase_date)->format('M d, Y') : '—' }}
                        </span>
                    </div>
                    <div>
                        <span class="block text-2xs font-bold text-gray-400 uppercase tracking-wider">Purchase Cost</span>
                        <span class="text-emerald-600 dark:text-emerald-450 font-bold block mt-1.5">
                            {{ $product->purchase_price ? '$' . number_format($product->purchase_price, 2) : '—' }}
                        </span>
                    </div>
                    <div>
                        <span class="block text-2xs font-bold text-gray-400 uppercase tracking-wider">Warranty Start</span>
                        <span class="text-gray-900 dark:text-white font-semibold block mt-1.5">{{ $product->purchase_date ? \Illuminate\Support\Carbon::parse($product->purchase_date)->format('M d, Y') : '—' }}</span>
                    </div>
                    <div>
                        <span class="block text-2xs font-bold text-gray-400 uppercase tracking-wider">Warranty Expiry</span>
                        <span class="text-gray-900 dark:text-white font-semibold block mt-1.5">
                            {{ $product->purchase_date ? \Illuminate\Support\Carbon::parse($product->purchase_date)->addYears(3)->format('M d, Y') : '—' }}
                        </span>
                    </div>
                </div>
            </x-card>

            @if ($isLicense || !empty($customFields))
                <!-- License Specs -->
                <x-card title="License Specifications">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4 text-sm">
                        <div>
                            <span class="block text-2xs font-bold text-gray-400 uppercase tracking-wider">Seats</span>
                            <span class="text-gray-900 dark:text-white font-semibold block mt-1.5">{{ $customFields['seats'] ?? '—' }}</span>
                        </div>
                        <div>
                            <span class="block text-2xs font-bold text-gray-400 uppercase tracking-wider">Expiration Date</span>
                            <span class="text-gray-900 dark:text-white font-semibold block mt-1.5">
                                {{ !empty($customFields['expiration_date']) ? \Illuminate\Support\Carbon::parse($customFields['expiration_date'])->format('M d, Y') : '—' }}
                            </span>
                        </div>
                        @if(!empty($customFields['product_key']))
                            <div class="col-span-2 border-t border-gray-100 dark:border-gray-700/60 pt-4 mt-2">
                                <span class="block text-2xs font-bold text-gray-400 uppercase tracking-wider mb-2">Product Key / Serial License</span>
                                <div class="flex items-center gap-2 bg-slate-50 dark:bg-gray-950 p-3 rounded-xl border border-gray-200 dark:border-gray-800">
                                    <span class="font-mono text-sm text-gray-800 dark:text-gray-250 select-all select-all-btn">{{ $customFields['product_key'] }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </x-card>
            @endif

            <!-- History Timeline -->
            <x-card title="Asset Timeline History">
                <div class="flow-root text-sm">
                    <ul role="list" class="-mb-8">
                        
                        <!-- Current Checkout / Deployment State -->
                        @if ($product->employee)
                            <li>
                                <div class="relative pb-8">
                                    <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200 dark:bg-gray-700" aria-hidden="true"></span>
                                    <div class="relative flex space-x-3">
                                        <div>
                                            <span class="h-8 w-8 rounded-full bg-blue-600 dark:bg-blue-500 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            </span>
                                        </div>
                                        <div class="flex-1 min-w-0 pt-1.5 flex justify-between space-x-4">
                                            <div>
                                                <p class="text-gray-700 dark:text-gray-300">
                                                    Checked out / assigned to <span class="font-semibold text-gray-900 dark:text-white">{{ $product->employee->name }}</span> ({{ $product->employee->employee_id }})
                                                </p>
                                            </div>
                                            <div class="text-right text-xs whitespace-nowrap text-gray-400">
                                                Active
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endif

                        <!-- Last Status Check / Update -->
                        <li>
                            <div class="relative pb-8">
                                <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200 dark:bg-gray-700" aria-hidden="true"></span>
                                <div class="relative flex space-x-3">
                                    <div>
                                        <span class="h-8 w-8 rounded-full bg-amber-500 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </span>
                                    </div>
                                    <div class="flex-1 min-w-0 pt-1.5 flex justify-between space-x-4">
                                        <div>
                                            <p class="text-gray-700 dark:text-gray-300">
                                                Status set to <span class="font-semibold text-gray-900 dark:text-white">{{ $product->status }}</span> @if($product->warehouse) at location <span class="font-semibold text-gray-900 dark:text-white">{{ $product->warehouse->name }}</span> @endif
                                            </p>
                                        </div>
                                        <div class="text-right text-xs whitespace-nowrap text-gray-400">
                                            {{ $product->updated_at->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <!-- Initial registration -->
                        <li>
                            <div class="relative pb-8">
                                <div class="relative flex space-x-3">
                                    <div>
                                        <span class="h-8 w-8 rounded-full bg-emerald-500 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </span>
                                    </div>
                                    <div class="flex-1 min-w-0 pt-1.5 flex justify-between space-x-4">
                                        <div>
                                            <p class="text-gray-700 dark:text-gray-300">
                                                Asset registered in inventory by <span class="font-semibold text-gray-900 dark:text-white">{{ $product->creator?->name ?? 'System Admin' }}</span>
                                            </p>
                                        </div>
                                        <div class="text-right text-xs whitespace-nowrap text-gray-400">
                                            {{ $product->created_at->format('M d, Y') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>

                    </ul>
                </div>
            </x-card>

        </div>

        <!-- Right 1 Col: Assignment & QR Code & Files -->
        <div class="space-y-6">
            
            <!-- Assignment Status -->
            <x-card title="Current Deployment">
                @if ($product->employee)
                    <div class="space-y-4">
                        <div class="p-4 bg-blue-50/50 dark:bg-blue-950/20 border border-blue-100 dark:border-blue-900/60 rounded-xl">
                            <span class="block text-2xs font-bold text-blue-800 dark:text-blue-300 uppercase tracking-wider mb-2">Assigned Assignee</span>
                            <div class="font-bold text-base text-gray-900 dark:text-white">{{ $product->employee->name }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400 font-mono mt-1">{{ $product->employee->employee_id }}</div>
                        </div>

                        <div class="text-sm space-y-2.5">
                            <div>
                                <span class="block text-2xs font-bold text-gray-450 uppercase tracking-wider">Department</span>
                                <span class="text-gray-900 dark:text-white font-medium">{{ $product->employee->department ?: '—' }}</span>
                            </div>
                            <div>
                                <span class="block text-2xs font-bold text-gray-450 uppercase tracking-wider">Location</span>
                                <span class="text-gray-900 dark:text-white font-medium">{{ $product->warehouse?->name ?? '—' }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-6">
                        <div class="w-12 h-12 rounded-full bg-emerald-100 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mx-auto mb-3 shadow-inner">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-250">Ready to Deploy</p>
                        <p class="text-xs text-gray-500 mt-1">This asset is currently in warehouse stock.</p>
                    </div>
                @endif
            </x-card>

            <!-- QR Code Generator Mock -->
            <x-card title="Asset Tag QR Code" bodyClass="flex flex-col items-center py-6">
                <!-- SVG QR Code Mock -->
                <div class="w-36 h-36 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-2.5 rounded-xl flex items-center justify-center shadow-sm">
                    <svg class="w-full h-full text-slate-800 dark:text-white" viewBox="0 0 24 24" fill="currentColor">
                        <!-- QR Code grid mockup -->
                        <path d="M2 2h6v6H2V2zm1 1v4h4V3H3zm11-1h6v6h-6V2zm1 1v4h4V3h-4zM2 14h6v6H2v-6zm1 1v4h4v-4H3zm14 0h3v3h-3v-3zm2 2h2v2h-2v-2zm-2 2h2v2h-2v-2zm-3-4h2v2h-2v-2zm2 2h-2v2h2v-2zm-4-2h2v2h-2v-2zm-1 2h2v2H9v-2zm3-3h2v2h-2v-2zm-2 0h2v2h-2v-2zM5 5h2v2H5V5zm12 0h2v2h-2V5zM5 17h2v2H5v-2z"/>
                    </svg>
                </div>
                <div class="text-center mt-3">
                    <span class="font-mono text-xs text-gray-500 dark:text-gray-400">{{ $product->product_code }}</span>
                    <button onclick="alert('Asset QR printed successfully')" class="block text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline mt-2">Generate QR PDF</button>
                </div>
            </x-card>

            <!-- Document Upload Mock -->
            <x-card title="Associated Documents">
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between p-2.5 bg-slate-50 dark:bg-gray-950 border border-gray-200 dark:border-gray-800 rounded-xl">
                        <div class="flex items-center gap-2 overflow-hidden">
                            <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            <span class="font-medium text-gray-700 dark:text-gray-300 truncate">purchase_invoice.pdf</span>
                        </div>
                        <a href="#" onclick="alert('Downloading invoice...')" class="text-xs font-bold text-blue-600 dark:text-blue-450 hover:underline flex-shrink-0">Download</a>
                    </div>
                    <div class="flex items-center justify-between p-2.5 bg-slate-50 dark:bg-gray-950 border border-gray-200 dark:border-gray-800 rounded-xl">
                        <div class="flex items-center gap-2 overflow-hidden">
                            <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            <span class="font-medium text-gray-700 dark:text-gray-300 truncate">warranty_cert.pdf</span>
                        </div>
                        <a href="#" onclick="alert('Downloading warranty document...')" class="text-xs font-bold text-blue-600 dark:text-blue-450 hover:underline flex-shrink-0">Download</a>
                    </div>
                </div>
            </x-card>

        </div>

    </div>
</x-app-layout>
