<?php

namespace App\Http\Controllers;

use App\Models\ProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = ProductRequest::query()
            ->with(['product.category', 'product.warehouse', 'user.employee'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('requests.index', compact('requests'));
    }

    public function approve(Request $request, ProductRequest $productRequest)
    {
        $request->validate(['notes' => ['nullable', 'string', 'max:1000']]);

        if ($productRequest->status !== 'Pending') {
            return redirect()->back()->with('error', 'This request has already been processed.');
        }

        $product = $productRequest->product;
        if (!$product) {
            $productRequest->update([
                'status' => 'Approved',
                'notes' => $request->get('notes'),
            ]);
            return redirect()->route('requests.index')->with('success', 'Unlisted product request approved.');
        }

        if (!$product->is_consumable) {
            if (!in_array($product->status, ['Available', 'In Stock']) || $product->employee_id) {
                return redirect()->back()->with('error', 'This asset is no longer available.');
            }
        } else {
            if (!in_array($product->status, ['Available', 'In Stock']) || $product->employee_id) {
                return redirect()->back()->with('error', 'This consumable stock batch is no longer available.');
            }
        }

        $employee = $productRequest->user->employee;
        if (!$employee) {
            return redirect()->back()->with('error', 'The requesting user does not have an employee profile. Please create one for ' . $productRequest->user->name . ' first.');
        }

        if ($product->is_consumable) {
            $requestedQty = $productRequest->requested_quantity ?? 1;
            if ($requestedQty > $product->quantity) {
                return redirect()->back()->with('error', 'Cannot approve request. Available stock quantity is less than the requested quantity.');
            }

            if ($requestedQty < $product->quantity) {
                // Decrement stock
                $product->decrement('quantity', $requestedQty);

                // Replicate for assignment
                $latestProduct = Product::where('item_type_id', $product->item_type_id)
                    ->latest('id')
                    ->value('product_code');
                $prefix = $product->itemType?->prefix ?: ($product->category?->prefix ?: 'AST');
                $nextNumber = 1;
                if ($latestProduct && \Illuminate\Support\Str::startsWith($latestProduct, $prefix)) {
                    $lastNumber = (int) \Illuminate\Support\Str::substr($latestProduct, strlen($prefix));
                    $nextNumber = $lastNumber + 1;
                }
                $newCode = $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

                $assignedProduct = $product->replicate();
                $assignedProduct->product_code = $newCode;
                $assignedProduct->quantity = $requestedQty;
                $assignedProduct->status = 'Assigned';
                $assignedProduct->employee_id = $employee->id;
                $assignedProduct->save();

                // Re-link request to newly created/assigned product
                $productRequest->update([
                    'product_id' => $assignedProduct->id,
                ]);
            } else {
                // $requestedQty == $product->quantity
                $product->update([
                    'employee_id' => $employee->id,
                    'status' => 'Assigned',
                ]);
            }
        } else {
            // Update product to assigned status and link employee
            $product->update([
                'employee_id' => $employee->id,
                'status' => 'Assigned',
            ]);
        }

        // Update request status
        $productRequest->update([
            'status' => 'Approved',
            'notes' => $request->get('notes'),
        ]);

        return redirect()->route('requests.index')->with('success', 'Asset request approved successfully. Product ' . ($product->is_consumable ? $product->name : $product->product_code) . ' is now assigned to ' . $employee->name . '.');
    }

    public function reject(Request $request, ProductRequest $productRequest)
    {
        $request->validate(['notes' => ['nullable', 'string', 'max:1000']]);

        if ($productRequest->status !== 'Pending') {
            return redirect()->back()->with('error', 'This request has already been processed.');
        }

        $productRequest->update([
            'status' => 'Rejected',
            'notes' => $request->get('notes'),
        ]);

        return redirect()->route('requests.index')->with('success', 'Asset request rejected.');
    }
}
