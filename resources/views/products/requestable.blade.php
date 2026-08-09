<x-app-layout>
    <x-slot name="header">
        Requestable Items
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

    <!-- Search Bar -->
    <x-card class="bg-white dark:bg-gray-800">
        <form method="GET" action="{{ route('products.requestable') }}" class="flex gap-4">
            <div class="flex-1">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search available products by name, code, brand, model..." class="w-full pl-9 pr-4 py-2.5 border border-gray-205 dark:border-gray-700 rounded-xl text-sm bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:focus:ring-blue-600 transition">
                </div>
            </div>
            <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition shadow-sm">
                Search
            </button>
            @if(request('search'))
                <a href="{{ route('products.requestable') }}" class="rounded-xl border border-gray-350 dark:border-gray-700 px-5 py-2.5 text-sm font-semibold text-gray-655 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                    Clear
                </a>
            @endif
        </form>
    </x-card>

    <!-- Requestable Items Table -->
    <div x-data="{ openRequestModal: false, requestUrl: '', productName: '', productCode: '' }">
        <x-card class="bg-white dark:bg-gray-800" bodyClass="p-0">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-250 dark:divide-gray-700 text-sm">
                    <thead class="bg-gray-50/60 dark:bg-gray-800/40 text-gray-500 dark:text-gray-400 font-semibold">
                        <tr>
                            <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Image</th>
                            <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Asset Tag</th>
                            <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Asset Name</th>
                            <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Category</th>
                            <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Model No.</th>
                            <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Location</th>
                            <th class="px-5 py-4 text-left text-xs uppercase tracking-wider">Status</th>
                            <th class="px-5 py-4 text-right text-xs uppercase tracking-wider">Actions</th>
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
                                <td class="px-5 py-4 font-mono text-xs text-gray-400">
                                    {{ $product->serial_number ?: '-' }}
                                </td>
                                <td class="px-5 py-4 text-xs font-medium">
                                    {{ $product->warehouse?->name ?: 'Not Stored' }}
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold uppercase tracking-wider bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-300">
                                        deployable
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <button 
                                        @click="
                                            requestUrl = '{{ route('products.request', $product) }}';
                                            productName = '{{ addslashes($product->name) }}';
                                            productCode = '{{ $product->product_code }}';
                                            openRequestModal = true;
                                        "
                                        class="rounded-xl bg-blue-600 px-4 py-2 text-xs font-bold text-white hover:bg-blue-700 transition shadow-sm"
                                    >
                                        Request
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-8 text-center text-gray-400">
                                    No requestable items found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($products->hasPages())
                <div class="px-5 py-4 border-t border-gray-150 dark:border-gray-700">
                    {{ $products->links() }}
                </div>
            @endif
        </x-card>

        <!-- Alpine.js Request Confirmation Modal -->
        <div 
            x-show="openRequestModal" 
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
                <!-- Modal backdrop -->
                <div class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm" @click="openRequestModal = false"></div>

                <!-- Centered modal card -->
                <div 
                    class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-200 dark:border-gray-700"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                >
                    <form :action="requestUrl" method="POST">
                        @csrf
                        <div class="px-6 pt-6 pb-4">
                            <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-gray-700">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Request Asset</h3>
                                <button type="button" @click="openRequestModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                            <div class="mt-4">
                                <p class="text-sm text-gray-600 dark:text-gray-350">
                                    You are submitting a request for <span class="font-bold text-gray-900 dark:text-white" x-text="productName"></span> (<span class="font-mono" x-text="productCode"></span>).
                                </p>
                                <div class="mt-4">
                                    <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Request Notes / Justification</label>
                                    <textarea name="notes" placeholder="Why do you need this asset? (e.g. Project onboarding, replacement)" rows="4" class="w-full border border-gray-205 dark:border-gray-700 rounded-xl text-sm bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:focus:ring-blue-600 transition p-3"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-850 px-6 py-4 flex justify-end gap-2">
                            <button type="button" @click="openRequestModal = false" class="rounded-xl border border-gray-350 dark:border-gray-700 px-4 py-2 text-xs font-bold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                                Cancel
                            </button>
                            <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 text-xs font-bold text-white hover:bg-blue-700 transition shadow-sm">
                                Submit Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
