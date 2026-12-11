<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\ItemType;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $products = Product::query()
            ->with(['warehouse', 'category', 'itemType', 'creator', 'employee'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->get('search');
                $query->where(function ($q) use ($search) {
                    $q->where('product_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%")
                        ->orWhere('model', 'like', "%{$search}%")
                        ->orWhereHas('warehouse', function ($warehouseQuery) use ($search) {
                            $warehouseQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('category', function ($categoryQuery) use ($search) {
                            $categoryQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('itemType', function ($itemTypeQuery) use ($search) {
                            $itemTypeQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('employee', function ($employeeQuery) use ($search) {
                            $employeeQuery->where('name', 'like', "%{$search}%")
                                         ->orWhere('employee_id', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('warehouse_id'), fn ($query) => $query->where('warehouse_id', $request->warehouse_id))
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->category_id))
            ->when($request->filled('item_type_id'), fn ($query) => $query->where('item_type_id', $request->item_type_id))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('sort_by'), function ($query) use ($request) {
                // Allowlist: never pass request input straight to orderBy.
                $sortable = [
                    'product_code', 'name', 'brand', 'model', 'serial_number',
                    'status', 'quantity', 'purchase_price', 'purchase_date',
                    'warehouse_id', 'category_id', 'item_type_id', 'employee_id',
                    'created_at', 'updated_at',
                ];
                $column = $request->get('sort_by');
                $direction = strtolower((string) $request->get('sort_dir', 'asc')) === 'desc' ? 'desc' : 'asc';

                if (in_array($column, $sortable, true)) {
                    $query->orderBy($column, $direction);
                } else {
                    $query->latest('created_at');
                }
            }, function ($query) {
                $query->latest('created_at');
            })
            ->paginate(15)
            ->withQueryString();

        $warehouses = Warehouse::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $itemTypes = ItemType::orderBy('name')->get();
        $employees = \App\Models\Employee::orderBy('name')->get();

        return view('products.index', compact('products', 'warehouses', 'categories', 'itemTypes', 'employees'));
    }

    public function create()
    {
        return view('products.create', [
            'warehouses' => Warehouse::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'itemTypes' => ItemType::orderBy('name')->get(),
            'employees' => \App\Models\Employee::orderBy('name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request)
    {
        $this->authorize('create', Product::class);

        $validated = $request->validated();
        $validated['created_by'] = auth()->id();
        $validated['is_consumable'] = $request->boolean('is_consumable');
        if (!$validated['is_consumable']) {
            $validated['quantity'] = 1;
        } else {
            $validated['quantity'] = isset($validated['quantity']) ? (int) $validated['quantity'] : 1;
        }

        if (auth()->check() && auth()->user()->isEmployee() && !empty($validated['employee_id'])) {
            $safetyStock = isset($validated['safety_stock']) ? (int) $validated['safety_stock'] : 10;
            $itemTypeId = isset($validated['item_type_id']) ? (int) $validated['item_type_id'] : null;
            $availableCount = Product::where('item_type_id', $itemTypeId)
                ->whereIn('status', ['Available', 'In Stock'])
                ->whereNull('employee_id')
                ->sum('quantity');
            if ($availableCount <= $safetyStock) {
                $itemTypeName = ItemType::find($itemTypeId)?->name ?? 'this item';
                return redirect()->back()->withInput()->with('error', "Cannot assign product. Available stock for '{$itemTypeName}' is at or below the safety stock level ({$safetyStock}). Only an administrator can assign it.");
            }
        }
        
        $categoryId = $validated['category_id'] ?? null;
        $category = Category::find($categoryId);
        $isLicense = $category && (
            str_contains(strtolower($category->name), 'licence') || 
            str_contains(strtolower($category->name), 'license')
        );

        if ($isLicense) {
            $validated['status'] = $validated['status'] ?? 'Available';
        }

        $validated['product_code'] = $this->generateProductCode(
            isset($validated['item_type_id']) ? (int) $validated['item_type_id'] : null,
            (int) $categoryId
        );

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('products', 'public');
        }

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        return view('products.show', [
            'product' => $product,
            'employees' => \App\Models\Employee::orderBy('name')->get(),
        ]);
    }

    public function edit(Product $product)
    {
        return view('products.edit', [
            'product' => $product,
            'warehouses' => Warehouse::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'itemTypes' => ItemType::orderBy('name')->get(),
            'employees' => \App\Models\Employee::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $this->authorize('update', $product);

        $validated = $request->validated();
        $validated['is_consumable'] = $request->boolean('is_consumable');
        if (!$validated['is_consumable']) {
            $validated['quantity'] = 1;
        } else {
            $validated['quantity'] = isset($validated['quantity']) ? (int) $validated['quantity'] : 1;
        }

        if (auth()->check() && auth()->user()->isEmployee() && !empty($validated['employee_id']) && $product->employee_id != $validated['employee_id']) {
            $safetyStock = isset($validated['safety_stock']) ? (int) $validated['safety_stock'] : ($product->safety_stock ?? 10);
            $itemTypeId = isset($validated['item_type_id']) ? (int) $validated['item_type_id'] : $product->item_type_id;
            $availableCount = Product::where('item_type_id', $itemTypeId)
                ->whereIn('status', ['Available', 'In Stock'])
                ->whereNull('employee_id')
                ->sum('quantity');
            if ($availableCount <= $safetyStock) {
                return redirect()->back()->withInput()->with('error', "Cannot assign product. Available stock is at or below the safety stock level ({$safetyStock}). Only an administrator can assign it.");
            }
        }

        $categoryId = $validated['category_id'] ?? null;
        $category = Category::find($categoryId);
        $isLicense = $category && (
            str_contains(strtolower($category->name), 'licence') || 
            str_contains(strtolower($category->name), 'license')
        );

        if ($isLicense) {
            $validated['status'] = $validated['status'] ?? 'Available';
            // Explicitly set null to clear these fields if updating to a license
            $validated['brand'] = $validated['brand'] ?? null;
            $validated['model'] = $validated['model'] ?? null;
            $validated['warehouse_id'] = $validated['warehouse_id'] ?? null;
            $validated['item_type_id'] = $validated['item_type_id'] ?? null;
        }

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);

        if ($product->employee_id) {
            return redirect()->route('products.index')->with('error', 'Cannot delete product because it is currently assigned to an employee.');
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

    public function getNextCode(Request $request)
    {
        $itemTypeId = $request->get('item_type_id');
        $categoryId = $request->get('category_id');
        if (!$itemTypeId && !$categoryId) {
            return response()->json(['code' => '']);
        }

        $code = $this->generateProductCode(
            $itemTypeId ? (int) $itemTypeId : null,
            (int) $categoryId
        );
        return response()->json(['code' => $code]);
    }

    protected function generateProductCode(?int $itemTypeId, int $categoryId): string
    {
        if ($itemTypeId) {
            $itemType = ItemType::findOrFail($itemTypeId);
            $prefix = $itemType->prefix;
            $queryField = 'item_type_id';
            $queryVal = $itemTypeId;
        } else {
            $category = Category::findOrFail($categoryId);
            $prefix = $category->prefix ?: 'LIC';
            $queryField = 'category_id';
            $queryVal = $categoryId;
        }

        $latestProduct = Product::where($queryField, $queryVal)
            ->latest('id')
            ->value('product_code');

        $nextNumber = 1;
        if ($latestProduct && Str::startsWith($latestProduct, $prefix)) {
            $lastNumber = (int) Str::substr($latestProduct, strlen($prefix));
            $nextNumber = $lastNumber + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function assignEmployee(Request $request, Product $product)
    {
        $request->validate([
            'employee_id' => ['nullable', 'exists:employees,id'],
            'assign_quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $employeeId = $request->get('employee_id');

        // Lock the product row for the whole read-check-write cycle so two
        // concurrent assignments cannot both pass the quantity check and
        // over-allocate (or double-assign) the same stock.
        $result = DB::transaction(function () use ($request, $product, $employeeId) {
            $product = Product::lockForUpdate()->findOrFail($product->id);

            if ($employeeId) {
                // Assigning the asset
                if (auth()->check() && auth()->user()->isEmployee()) {
                    $safetyStock = $product->safety_stock ?? 10;
                    $availableCount = Product::where('item_type_id', $product->item_type_id)
                        ->whereIn('status', ['Available', 'In Stock'])
                        ->whereNull('employee_id')
                        ->sum('quantity');
                    if ($availableCount <= $safetyStock) {
                        $itemTypeName = $product->itemType?->name ?? 'this item';

                        return ['error' => "Cannot assign product. Available stock for '{$itemTypeName}' is at or below the safety stock level ({$safetyStock}). Only an administrator can assign it."];
                    }
                }

                if ($product->is_consumable) {
                    $assignQty = (int) $request->get('assign_quantity', 1);
                    if ($assignQty > $product->quantity) {
                        return ['error' => "Cannot assign more than available quantity ({$product->quantity})."];
                    }

                    if ($assignQty < $product->quantity) {
                        // Decrement current product quantity
                        $product->decrement('quantity', $assignQty);

                        // Replicate the product for assignment
                        $assignedProduct = $product->replicate();
                        $assignedProduct->product_code = $this->generateProductCode(
                            $product->item_type_id,
                            $product->category_id
                        );
                        $assignedProduct->quantity = $assignQty;
                        $assignedProduct->status = 'Assigned';
                        $assignedProduct->employee_id = $employeeId;
                        $assignedProduct->save();
                    } else {
                        // $assignQty == $product->quantity
                        $product->update([
                            'status' => 'Assigned',
                            'employee_id' => $employeeId,
                        ]);
                    }
                } else {
                    $product->update([
                        'status' => 'Assigned',
                        'employee_id' => $employeeId,
                    ]);
                }

                return ['success' => 'Employee assigned to product successfully.'];
            }

            // Unassigning the asset
            if ($product->is_consumable) {
                // Find matching available consumable to merge back (locked,
                // so a concurrent assignment can't take it mid-merge).
                $availableProduct = Product::where('warehouse_id', $product->warehouse_id)
                    ->where('category_id', $product->category_id)
                    ->where('item_type_id', $product->item_type_id)
                    ->where('is_consumable', true)
                    ->whereNull('employee_id')
                    ->whereIn('status', ['Available', 'In Stock'])
                    ->lockForUpdate()
                    ->first();

                if ($availableProduct && $availableProduct->id !== $product->id) {
                    $availableProduct->increment('quantity', $product->quantity);
                    $product->delete();
                } else {
                    $product->update([
                        'employee_id' => null,
                        'status' => 'Available',
                    ]);
                }
            } else {
                $product->update([
                    'employee_id' => null,
                    'status' => 'Available',
                ]);
            }

            return ['success' => 'Product unassigned successfully.'];
        });

        if (isset($result['error'])) {
            return redirect()->back()->with('error', $result['error']);
        }

        $redirectTo = $this->localRedirectPath($request);
        if ($redirectTo !== null) {
            return redirect($redirectTo)->with('success', $result['success']);
        }

        return redirect()->route('products.index')->with('success', $result['success']);
    }

    /**
     * Validate a user-supplied redirect target down to a local path.
     *
     * Accepts local paths ("/employees/1/edit") and same-host absolute
     * URLs (what route() puts in the hidden redirect_to field). Anything
     * else — external hosts, protocol-relative "//host", backslashes —
     * is rejected so this cannot be used as an open redirect.
     */
    protected function localRedirectPath(Request $request): ?string
    {
        $target = $request->get('redirect_to');

        if (! is_string($target) || $target === '' || str_contains($target, '\\')) {
            return null;
        }

        $parts = parse_url($target);

        if ($parts === false || empty($parts['path']) || ! str_starts_with($parts['path'], '/')
            || str_starts_with($parts['path'], '//')) {
            return null;
        }

        if (! empty($parts['host']) && $parts['host'] !== $request->getHost()) {
            return null;
        }

        $path = $parts['path'];
        if (! empty($parts['query'])) {
            $path .= '?'.$parts['query'];
        }

        return $path;
    }

    public function requestableIndex(Request $request)
    {
        $products = Product::query()
            ->with(['warehouse', 'category', 'itemType'])
            ->orderByRaw("CASE WHEN status IN ('Available', 'In Stock') AND employee_id IS NULL AND (is_consumable = 0 OR quantity > 0) THEN 0 ELSE 1 END")
            ->latest('created_at')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->get('search');
                $query->where(function ($q) use ($search) {
                    $q->where('product_code', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%")
                      ->orWhere('brand', 'like', "%{$search}%")
                      ->orWhere('model', 'like', "%{$search}%");
                });
            })
            ->paginate(15)
            ->withQueryString();

        return view('products.requestable', compact('products'));
    }

    public function requestProduct(Request $request, Product $product)
    {
        $request->validate([
            'requested_quantity' => ['nullable', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
        ]);

        $requestedQty = 1;
        if ($product->is_consumable) {
            $requestedQty = (int) $request->get('requested_quantity', 1);
            if (($product->status === 'Available' || $product->status === 'In Stock') && $product->quantity > 0 && $requestedQty > $product->quantity) {
                return redirect()->back()->with('error', "Cannot request more than available quantity ({$product->quantity}).");
            }
        }

        $existingRequest = \App\Models\ProductRequest::where('product_id', $product->id)
            ->where('user_id', auth()->id())
            ->where('status', 'Pending')
            ->first();

        if ($existingRequest) {
            return redirect()->back()->with('error', 'You already have a pending request for this product.');
        }

        \App\Models\ProductRequest::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'status' => 'Pending',
            'notes' => $request->get('notes'),
            'requested_quantity' => $requestedQty,
        ]);

        return redirect()->route('products.my-requests')->with('success', 'Asset request submitted successfully.');
    }

    public function requestCustomProduct(Request $request)
    {
        $request->validate([
            'requested_product_name' => ['required', 'string', 'max:255'],
            'requested_product_description' => ['required', 'string'],
            'requested_quantity' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
        ]);

        \App\Models\ProductRequest::create([
            'product_id' => null,
            'user_id' => auth()->id(),
            'status' => 'Pending',
            'requested_product_name' => $request->get('requested_product_name'),
            'requested_product_description' => $request->get('requested_product_description'),
            'requested_quantity' => $request->get('requested_quantity'),
            'notes' => $request->get('notes'),
        ]);

        return redirect()->route('products.my-requests')->with('success', 'Custom item request submitted successfully.');
    }

    public function myAssetsIndex()
    {
        $employee = auth()->user()->employee;
        $products = $employee 
            ? Product::where('employee_id', $employee->id)->with(['category', 'warehouse'])->paginate(15)
            : collect();

        return view('products.my_assets', compact('products'));
    }

    public function myRequestsIndex()
    {
        $requests = \App\Models\ProductRequest::where('user_id', auth()->id())
            ->with(['product.category', 'product.warehouse'])
            ->latest()
            ->paginate(15);

        return view('products.my_requests', compact('requests'));
    }
}
