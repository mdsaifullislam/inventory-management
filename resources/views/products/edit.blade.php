<x-app-layout>
    <x-slot name="header">
        Edit Product (Asset): {{ $product->name }}
    </x-slot>

    <!-- Error Alerts -->
    @if ($errors->any())
        <x-card class="border-red-200 dark:border-red-900 bg-red-50/50 dark:bg-red-950/20" headerClass="text-red-800 dark:text-red-300">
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

    <form action="{{ route('products.update', $product) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left Panel (2 Columns): Asset Form Details -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Category and Name Card -->
                <x-card title="General Information">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Category *</label>
                            <select name="category_id" id="category_select" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                                <option value="">Select category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" data-kind="{{ $category->effectiveKind() }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Asset Tag (Product Code) *</label>
                            <input type="text" name="product_code" value="{{ old('product_code', $product->product_code) }}" readonly class="w-full rounded-xl border border-gray-305 dark:border-gray-750 bg-gray-150 dark:bg-gray-950 text-gray-500 dark:text-gray-400 cursor-not-allowed py-2 px-3 text-sm focus:outline-none" required>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Asset / Product Name *</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                        </div>
                        <div class="col-span-2 flex flex-col md:flex-row gap-6 mt-2">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_consumable" id="is_consumable_checkbox" value="1" class="rounded border-gray-300 dark:border-gray-700 text-blue-600 focus:ring-blue-500 bg-slate-50 dark:bg-gray-900 h-4.5 w-4.5 transition" @checked(old('is_consumable', $product->is_consumable))>
                                <span class="ms-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Consumable Product (Managed by Quantity)</span>
                            </label>
                        </div>
                        <div class="col-span-2 hidden" id="quantity_container">
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Quantity *</label>
                            <input type="number" name="quantity" id="quantity_input" value="{{ old('quantity', $product->quantity ?? 1) }}" min="1" placeholder="e.g. 100" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition">
                        </div>
                    </div>
                </x-card>

                <!-- Hardware Fields Card (Dynamically shown/hidden) -->
                <div id="hardware-fields-container">
                    <x-card title="Hardware Specifications">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Brand / Manufacturer *</label>
                                <input type="text" name="brand" id="brand_input" value="{{ old('brand', $product->brand) }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Model *</label>
                                <input type="text" name="model" id="model_input" value="{{ old('model', $product->model) }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Serial Number</label>
                                <input type="text" name="serial_number" value="{{ old('serial_number', $product->serial_number) }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Warehouse / Location *</label>
                                <select name="warehouse_id" id="warehouse_input" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                                    <option value="">Select Warehouse...</option>
                                    @foreach ($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}" @selected(old('warehouse_id', $product->warehouse_id) == $warehouse->id)>{{ $warehouse->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Item Type *</label>
                                <select name="item_type_id" id="item_type_input" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                                    <option value="">Select Item Type...</option>
                                    @foreach ($itemTypes as $itemType)
                                        <option value="{{ $itemType->id }}" @selected(old('item_type_id', $product->item_type_id) == $itemType->id)>{{ $itemType->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </x-card>
                </div>

                <!-- License Fields Card (Dynamically shown/hidden) -->
                <div id="license-fields-container" class="hidden">
                    <x-card title="License Specifications">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Company</label>
                                <input type="text" name="custom_fields[company]" value="{{ old('custom_fields.company', $product->custom_fields['company'] ?? '') }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Seats</label>
                                <input type="number" name="custom_fields[seats]" value="{{ old('custom_fields.seats', $product->custom_fields['seats'] ?? '') }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Min. Quantity</label>
                                <input type="number" name="custom_fields[min_qty]" value="{{ old('custom_fields.min_qty', $product->custom_fields['min_qty'] ?? '') }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Product Key</label>
                                <input type="text" name="custom_fields[product_key]" value="{{ old('custom_fields.product_key', $product->custom_fields['product_key'] ?? '') }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Manufacturer</label>
                                <input type="text" name="custom_fields[manufacturer]" value="{{ old('custom_fields.manufacturer', $product->custom_fields['manufacturer'] ?? '') }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Licensed To</label>
                                <input type="text" name="custom_fields[licensed_to]" value="{{ old('custom_fields.licensed_to', $product->custom_fields['licensed_to'] ?? '') }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Licensed To Email</label>
                                <input type="email" name="custom_fields[licensed_to_email]" value="{{ old('custom_fields.licensed_to_email', $product->custom_fields['licensed_to_email'] ?? '') }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Expiration Date</label>
                                <input type="date" name="custom_fields[expiration_date]" value="{{ old('custom_fields.expiration_date', $product->custom_fields['expiration_date'] ?? '') }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition">
                            </div>
                        </div>
                    </x-card>
                </div>

                <!-- Description Card -->
                <x-card title="Notes & Description">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Asset Description</label>
                        <textarea name="description" rows="4" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition">{{ old('description', $product->description) }}</textarea>
                    </div>
                </x-card>

            </div>

            <!-- Right Panel (1 Column): Stock Levels, Deployments, Submit -->
            <div class="space-y-6">
                
                <!-- Deployment & Status Card (For Hardware Only) -->
                <div id="deployment-card-container">
                    <x-card title="Deployment & Status">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Asset Status</label>
                                <select name="status" id="status_select" class="w-full rounded-xl border border-gray-350 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800 dark:text-white transition">
                                    @foreach (['Available', 'Assigned', 'Maintenance', 'Damaged', 'Disposed', 'In Stock', 'Reserved'] as $status)
                                        <option value="{{ $status }}" @selected(old('status', $product->status) === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Assign to Employee</label>
                                <select name="employee_id" id="employee_select" class="w-full rounded-xl border border-gray-350 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-850 dark:text-white transition">
                                    <option value="">Select Employee (Optional)</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}" @selected(old('employee_id', $product->employee_id) == $employee->id)>
                                            {{ $employee->name }} ({{ $employee->employee_id }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </x-card>
                </div>

                <!-- Purchase Card -->
                <x-card title="Purchase & Stock levels">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Purchase Date</label>
                            <input type="date" name="purchase_date" value="{{ old('purchase_date', $product->purchase_date ? \Illuminate\Support\Carbon::parse($product->purchase_date)->format('Y-m-d') : '') }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition">
                        </div>
                        <div>
                            <label id="purchase_price_label" class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Purchase Price (USD)</label>
                            <input type="number" step="0.01" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}" placeholder="0.00" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Safety Stock Level</label>
                            <input type="number" name="safety_stock" value="{{ old('safety_stock', $product->safety_stock) }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Re-order Level</label>
                            <input type="number" name="reorder_level" value="{{ old('reorder_level', $product->reorder_level) }}" class="w-full rounded-xl border border-gray-305 dark:border-gray-700 bg-slate-50 dark:bg-gray-900 py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 dark:text-white transition" required>
                        </div>
                    </div>
                </x-card>

                <!-- Save Actions -->
                <x-card class="bg-gray-50/50 dark:bg-gray-800/40">
                    <div class="flex flex-col gap-2">
                        <button type="submit" class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 text-sm transition shadow-sm">
                            Update Product
                        </button>
                        <a href="{{ route('products.show', $product) }}" class="w-full text-center rounded-xl border border-gray-350 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 font-bold py-2.5 text-sm transition">
                            Cancel
                        </a>
                    </div>
                </x-card>

            </div>

        </div>
    </form>

    <!-- Category Toggling Javascript -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const categorySelect = document.getElementById('category_select');
            const employeeSelect = document.getElementById('employee_select');
            const statusSelect = document.getElementById('status_select');
            const licenseFields = document.getElementById('license-fields-container');
            const hardwareFields = document.getElementById('hardware-fields-container');
            const deploymentCard = document.getElementById('deployment-card-container');
            const purchasePriceLabel = document.getElementById('purchase_price_label');

            const brandInput = document.getElementById('brand_input');
            const modelInput = document.getElementById('model_input');
            const warehouseSelect = document.getElementById('warehouse_input');
            const itemTypeSelect = document.getElementById('item_type_input');

            if (employeeSelect && statusSelect) {
                employeeSelect.addEventListener('change', function () {
                    if (this.value) {
                        statusSelect.value = 'Assigned';
                    } else if (statusSelect.value === 'Assigned') {
                        statusSelect.value = 'Available';
                    }
                });
            }

            function toggleLicenseFields() {
                const selectedOption = categorySelect.options[categorySelect.selectedIndex];
                // Behaviour keys off categories.kind (data-kind), not the
                // display name, matching server-side validation.
                const isLicense = !!selectedOption && selectedOption.getAttribute('data-kind') === 'license';
                
                if (isLicense) {
                    licenseFields.classList.remove('hidden');
                    hardwareFields.classList.add('hidden');
                    if (deploymentCard) deploymentCard.classList.add('hidden');

                    if (brandInput) brandInput.removeAttribute('required');
                    if (modelInput) modelInput.removeAttribute('required');
                    if (warehouseSelect) warehouseSelect.removeAttribute('required');
                    if (itemTypeSelect) itemTypeSelect.removeAttribute('required');

                    if (purchasePriceLabel) purchasePriceLabel.textContent = 'Purchase Cost (USD)';
                } else {
                    licenseFields.classList.add('hidden');
                    hardwareFields.classList.remove('hidden');
                    if (deploymentCard) deploymentCard.classList.remove('hidden');

                    if (brandInput) brandInput.setAttribute('required', 'required');
                    if (modelInput) modelInput.setAttribute('required', 'required');
                    if (warehouseSelect) warehouseSelect.setAttribute('required', 'required');
                    if (itemTypeSelect) itemTypeSelect.setAttribute('required', 'required');

                    if (purchasePriceLabel) purchasePriceLabel.textContent = 'Purchase Price (USD)';
                }
            }

            if (categorySelect && licenseFields) {
                categorySelect.addEventListener('change', toggleLicenseFields);
                toggleLicenseFields();
            }

            const isConsumableCheckbox = document.getElementById('is_consumable_checkbox');
            const quantityContainer = document.getElementById('quantity_container');
            const quantityInput = document.getElementById('quantity_input');
            const serialInput = document.querySelector('input[name="serial_number"]');

            function toggleConsumable() {
                if (isConsumableCheckbox.checked) {
                    quantityContainer.classList.remove('hidden');
                    quantityInput.setAttribute('required', 'required');
                    if (serialInput) {
                        serialInput.removeAttribute('required');
                    }
                } else {
                    quantityContainer.classList.add('hidden');
                    quantityInput.removeAttribute('required');
                }
            }

            if (isConsumableCheckbox) {
                isConsumableCheckbox.addEventListener('change', toggleConsumable);
                toggleConsumable();
            }
        });
    </script>
</x-app-layout>
