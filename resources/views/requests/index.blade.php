<x-app-layout>
    <x-slot name="header">
        Asset Requests Management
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

    <!-- Filter Toolbar -->
    <x-card class="bg-white dark:bg-gray-800">
        <form method="GET" action="{{ route('requests.index') }}" class="flex gap-4">
            <div class="w-64">
                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Request Status</label>
                <select name="status" class="w-full border border-gray-205 dark:border-gray-700 rounded-xl text-sm bg-gray-50 dark:bg-gray-900 text-gray-850 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-600 focus:border-transparent transition py-2 px-3">
                    <option value="">All Requests</option>
                    @foreach(['Pending', 'Approved', 'Rejected'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-semibold text-white hover:bg-blue-700 transition shadow-sm">
                    Apply Filter
                </button>
            </div>
            @if(request('status'))
                <div class="flex items-end">
                    <a href="{{ route('requests.index') }}" class="rounded-xl border border-gray-350 dark:border-gray-700 px-5 py-2.5 text-xs font-semibold text-gray-655 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                        Clear Filter
                    </a>
                </div>
            @endif
        </form>
    </x-card>

    <!-- Requests Table -->
    <div x-data="{ openModal: false, modalAction: '', modalTitle: '', notesLabel: '', productName: '', requesterName: '' }">
        <x-card class="bg-white dark:bg-gray-800" bodyClass="p-0">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-250 dark:divide-gray-700 text-sm">
                    <thead class="bg-gray-50/60 dark:bg-gray-800/40 text-gray-500 dark:text-gray-400 font-semibold">
                        <tr>
                            <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Date</th>
                            <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Requester</th>
                            <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Asset Item</th>
                            <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Category</th>
                            <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Justification</th>
                            <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Status</th>
                            <th class="px-5 py-4 text-right text-xs uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-150 dark:divide-gray-700 bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                        @forelse ($requests as $req)
                            <tr class="hover:bg-slate-50 dark:hover:bg-gray-750/30 transition">
                                <td class="px-5 py-4 whitespace-nowrap text-xs text-gray-400">
                                    {{ $req->created_at->format('M d, Y h:i A') }}
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-bold text-gray-900 dark:text-white">
                                        {{ $req->user->employee?->name ?: $req->user->name }}
                                    </div>
                                    <div class="text-xs text-gray-400 font-mono">
                                        {{ $req->user->employee?->employee_id ?: 'No Employee ID' }}
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($req->product)
                                        <div class="font-semibold text-gray-900 dark:text-white">
                                            {{ $req->product->name }}
                                            @if ($req->product->is_consumable)
                                                <span class="block text-xs text-blue-600 dark:text-blue-400 font-semibold mt-0.5">Requested Qty: {{ $req->requested_quantity }}</span>
                                            @endif
                                        </div>
                                        <div class="text-2xs text-gray-400 font-mono">{{ $req->product->product_code }}</div>
                                    @else
                                        <div class="font-bold text-purple-700 dark:text-purple-400">
                                            [Unlisted] {{ $req->requested_product_name }}
                                            <span class="block text-xs text-purple-600 dark:text-purple-300 font-semibold mt-0.5">Requested Qty: {{ $req->requested_quantity }}</span>
                                        </div>
                                        @if($req->requested_product_description)
                                            <div class="text-xs text-gray-450 dark:text-gray-400 font-sans italic border-l-2 border-purple-300 pl-2 mt-1">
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
                                    @elseif (!$req->product)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-105 dark:bg-purple-950/40 text-purple-800 dark:text-purple-300">
                                            Unlisted
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-xs text-gray-450 dark:text-gray-400 max-w-xs truncate" title="{{ $req->notes }}">
                                    {{ $req->notes ?: '-' }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider
                                        {{ $req->status === 'Approved' ? 'bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-300' : ($req->status === 'Rejected' ? 'bg-red-100 dark:bg-red-950/40 text-red-800 dark:text-red-300' : 'bg-amber-100 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300') }}">
                                        {{ $req->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    @if ($req->status === 'Pending')
                                        <div class="flex justify-end gap-2 items-center">
                                            @if(!$req->product)
                                                <a 
                                                    href="{{ route('products.create', ['name' => $req->requested_product_name]) }}"
                                                    class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-indigo-700 transition shadow-sm inline-flex items-center"
                                                    target="_blank"
                                                >
                                                    Add to Product List
                                                </a>
                                            @endif
                                            <button 
                                                @click="
                                                    modalAction = '{{ route('requests.approve', $req) }}';
                                                    modalTitle = 'Approve Request';
                                                    notesLabel = 'Approval Notes (e.g. Serial checked out, shipping details)';
                                                    productName = '{{ addslashes($req->product ? $req->product->name : $req->requested_product_name) }}';
                                                    requesterName = '{{ addslashes($req->user->employee?->name ?: $req->user->name) }}';
                                                    openModal = true;
                                                "
                                                class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-emerald-700 transition shadow-sm"
                                            >
                                                Approve
                                            </button>
                                            <button 
                                                @click="
                                                    modalAction = '{{ route('requests.reject', $req) }}';
                                                    modalTitle = 'Reject Request';
                                                    notesLabel = 'Rejection Reason (this will be visible to the requester)';
                                                    productName = '{{ addslashes($req->product ? $req->product->name : $req->requested_product_name) }}';
                                                    requesterName = '{{ addslashes($req->user->employee?->name ?: $req->user->name) }}';
                                                    openModal = true;
                                                "
                                                class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-red-700 transition shadow-sm"
                                            >
                                                Reject
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-400">Processed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-gray-400">
                                    No asset requests found.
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

        <!-- Alpine.js Process Modal -->
        <div 
            x-show="openModal" 
            class="fixed inset-0 z-50 overflow-y-auto" 
            style="display: none;"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
        >
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm" @click="openModal = false"></div>

                <div 
                    class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-200 dark:border-gray-700"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                >
                    <form :action="modalAction" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="px-6 pt-6 pb-4">
                            <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-gray-700">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white" x-text="modalTitle"></h3>
                                <button type="button" @click="openModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                            <div class="mt-4">
                                <p class="text-sm text-gray-600 dark:text-gray-350">
                                    Processing request for asset <span class="font-bold text-gray-900 dark:text-white" x-text="productName"></span> requested by <span class="font-bold text-gray-900 dark:text-white" x-text="requesterName"></span>.
                                </p>
                                <div class="mt-4">
                                    <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2" x-text="notesLabel"></label>
                                    <textarea name="notes" placeholder="Enter notes..." rows="3" class="w-full border border-gray-205 dark:border-gray-700 rounded-xl text-sm bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:focus:ring-blue-600 transition p-3"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-850 px-6 py-4 flex justify-end gap-2">
                            <button type="button" @click="openModal = false" class="rounded-xl border border-gray-350 dark:border-gray-700 px-4 py-2 text-xs font-bold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                                Close
                            </button>
                            <button type="submit" class="rounded-xl px-4 py-2 text-xs font-bold text-white hover:opacity-90 transition shadow-sm"
                                :class="modalTitle.includes('Reject') ? 'bg-red-600' : 'bg-emerald-600'">
                                Submit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
