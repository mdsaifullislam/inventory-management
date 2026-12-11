<x-app-layout>
    <x-slot name="header">
        Edit Employee: {{ $employee->name }}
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

    <!-- Success & Error Alerts -->
    <div class="space-y-4 mb-6">
        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif
        @if (session('error'))
            <x-alert type="error" :message="session('error')" />
        @endif
    </div>

    @if (! $employee->user_id)
        <div class="max-w-2xl mb-6">
            <x-card class="border-amber-200 dark:border-amber-900 bg-amber-50/50 dark:bg-amber-950/20">
                @if ($relinkCandidate)
                    <p class="text-sm text-amber-800 dark:text-amber-300 mb-3">
                        This employee is not linked to a login account, but an unlinked account
                        (<strong>{{ $relinkCandidate->email }}</strong>) matches their email.
                        Link them so edits sync and deleting the employee also removes the login.
                    </p>
                    <form action="{{ route('employees.relink', $employee) }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold px-5 py-2.5 transition shadow-sm">
                            Link login account
                        </button>
                    </form>
                @else
                    <p class="text-sm text-amber-800 dark:text-amber-300">
                        This employee is not linked to a login account and no unlinked account matches
                        their email. If they have an account under a different email, update the email
                        below to match it, then use the relink option that appears here.
                    </p>
                @endif
            </x-card>
        </div>
    @endif

    <div class="max-w-2xl">
        <form action="{{ route('employees.update', $employee) }}" method="POST">
            @csrf
            @method('PUT')

            <x-card title="Employee Information" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Employee ID</label>
                        <input type="text" name="employee_id" value="{{ old('employee_id', $employee->employee_id) }}" readonly class="w-full rounded-xl border border-gray-305 dark:border-gray-750 bg-gray-150 dark:bg-gray-950 text-gray-550 dark:text-gray-400 cursor-not-allowed py-2 px-3 text-sm focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name', $employee->name) }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Department *</label>
                        <input type="text" name="department" value="{{ old('department', $employee->department) }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Designation / Title *</label>
                        <input type="text" name="designation" value="{{ old('designation', $employee->designation) }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email', $employee->email) }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition">
                    </div>
                </div>

                <div class="flex items-center gap-3 border-t border-gray-100 dark:border-gray-700/60 pt-4 mt-6">
                    <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-5 py-2.5 transition shadow-sm">
                        Update Employee
                    </button>
                    <a href="{{ route('employees.index') }}" class="rounded-xl border border-gray-350 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 text-xs font-bold px-5 py-2.5 transition">
                        Cancel
                    </a>
                </div>
            </x-card>
        </form>
    </div>

    <!-- Assigned Assets & Request History -->
    <div class="mt-8 space-y-6">
        <!-- Assign New Asset -->
        <x-card title="Assign New Asset">
            <form action="" method="POST" id="assign-asset-form" class="flex flex-col md:flex-row md:items-end gap-4">
                @csrf
                @method('PATCH')
                <div class="flex-1">
                    <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Select Asset to Assign</label>
                    <select name="product_id" id="product_id_select" required class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition">
                        <option value="">-- Choose an Available Asset --</option>
                        @foreach ($availableProducts as $prod)
                            <option value="{{ $prod->id }}" data-action="{{ route('products.assign', $prod) }}" data-consumable="{{ $prod->is_consumable ? '1' : '0' }}" data-max="{{ $prod->quantity }}">
                                {{ $prod->name }} ({{ $prod->product_code }}) - {{ $prod->category?->name ?? 'No Category' }} @if($prod->is_consumable) (Stock: {{ $prod->quantity }}) @endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="hidden w-32" id="assign_quantity_container">
                    <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Qty to Assign</label>
                    <input type="number" name="assign_quantity" id="assign_quantity_input" min="1" value="1" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition">
                </div>
                <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                <input type="hidden" name="redirect_to" value="{{ route('employees.edit', $employee) }}">
                <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-5 py-2.5 transition shadow-sm h-[42px] flex items-center justify-center">
                    Assign Asset
                </button>
            </form>
            <script>
                document.getElementById('product_id_select').addEventListener('change', function() {
                    var option = this.options[this.selectedIndex];
                    var isConsumable = option ? option.getAttribute('data-consumable') === '1' : false;
                    var maxVal = option ? option.getAttribute('data-max') : 1;
                    var qtyContainer = document.getElementById('assign_quantity_container');
                    var qtyInput = document.getElementById('assign_quantity_input');
                    if (isConsumable) {
                        qtyContainer.classList.remove('hidden');
                        qtyInput.setAttribute('max', maxVal);
                        qtyInput.setAttribute('required', 'required');
                        qtyInput.value = 1;
                    } else {
                        qtyContainer.classList.add('hidden');
                        qtyInput.removeAttribute('required');
                        qtyInput.removeAttribute('max');
                    }
                });

                document.getElementById('assign-asset-form').addEventListener('submit', function(e) {
                    var select = document.getElementById('product_id_select');
                    var selectedOption = select.options[select.selectedIndex];
                    var actionUrl = selectedOption ? selectedOption.getAttribute('data-action') : null;
                    if (actionUrl) {
                        this.action = actionUrl;
                    } else {
                        e.preventDefault();
                        alert('Please select a valid asset.');
                    }
                });
            </script>
        </x-card>

        <!-- Assigned Assets -->
        <x-card title="Assigned Assets" bodyClass="p-0">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-250 dark:divide-gray-700 text-sm">
                    <thead class="bg-gray-50/60 dark:bg-gray-800/40 text-gray-500 dark:text-gray-400 font-semibold">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs uppercase tracking-wider">Asset Tag</th>
                            <th class="px-5 py-3 text-left text-xs uppercase tracking-wider">Asset Name</th>
                            <th class="px-5 py-3 text-left text-xs uppercase tracking-wider">Category</th>
                            <th class="px-5 py-3 text-left text-xs uppercase tracking-wider">Location</th>
                            <th class="px-5 py-3 text-left text-xs uppercase tracking-wider">Status</th>
                            <th class="px-5 py-3 text-right text-xs uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-150 dark:divide-gray-700 bg-white dark:bg-gray-800 text-gray-660 dark:text-gray-300">
                        @forelse ($assignedProducts as $asset)
                            <tr class="hover:bg-slate-50 dark:hover:bg-gray-750/30 transition">
                                <td class="px-5 py-3.5 font-mono text-xs font-bold text-gray-500 dark:text-gray-400">
                                    {{ $asset->product_code }}
                                </td>
                                <td class="px-5 py-3.5 font-bold text-gray-900 dark:text-white">
                                    {{ $asset->name }} @if($asset->is_consumable) <span class="text-xs font-normal text-gray-550 dark:text-gray-400 font-sans">(Qty: {{ $asset->quantity }})</span> @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    {{ $asset->category?->name ?: '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-xs">
                                    {{ $asset->warehouse?->name ?: '-' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-2xs font-bold uppercase tracking-wider bg-blue-100 text-blue-800 dark:bg-blue-950/40 dark:text-blue-300">
                                        {{ $asset->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right text-xs font-bold whitespace-nowrap">
                                    <form action="{{ route('products.assign', $asset) }}" method="POST" class="inline" onsubmit="return confirm('Unassign this asset from the employee?');">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="employee_id" value="">
                                        <input type="hidden" name="redirect_to" value="{{ route('employees.edit', $employee) }}">
                                        <button type="submit" class="text-red-650 dark:text-red-400 hover:underline">Unassign</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-6 text-center text-gray-450 dark:text-gray-400">
                                    No assets currently assigned to this employee.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>

        <!-- Request History -->
        <x-card title="Asset Request History" bodyClass="p-0">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-250 dark:divide-gray-700 text-sm">
                    <thead class="bg-gray-50/60 dark:bg-gray-800/40 text-gray-500 dark:text-gray-400 font-semibold">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs uppercase tracking-wider">Date</th>
                            <th class="px-5 py-3 text-left text-xs uppercase tracking-wider">Asset Item</th>
                            <th class="px-5 py-3 text-left text-xs uppercase tracking-wider">Status</th>
                            <th class="px-5 py-3 text-left text-xs uppercase tracking-wider">Notes / Justification</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-150 dark:divide-gray-700 bg-white dark:bg-gray-800 text-gray-660 dark:text-gray-300">
                        @forelse ($requests as $req)
                            <tr class="hover:bg-slate-50 dark:hover:bg-gray-750/30 transition">
                                <td class="px-5 py-3.5 text-xs text-gray-400 whitespace-nowrap">
                                    {{ $req->created_at->format('M d, Y h:i A') }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-gray-950 dark:text-white">{{ $req->product->name }}</div>
                                    <div class="text-2xs font-mono text-gray-450 mt-0.5">{{ $req->product->product_code }}</div>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-2xs font-bold uppercase tracking-wider
                                        {{ $req->status === 'Approved' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300' : ($req->status === 'Rejected' ? 'bg-red-100 text-red-800 dark:bg-red-950/40 dark:text-red-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950/40 dark:text-amber-300') }}">
                                        {{ $req->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-gray-450 dark:text-gray-400 max-w-sm truncate" title="{{ $req->notes }}">
                                    {{ $req->notes ?: '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-6 text-center text-gray-450 dark:text-gray-400">
                                    No requests found for this employee.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>
</x-app-layout>
