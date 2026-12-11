<?php

namespace App\Http\Controllers;

use App\Models\ProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        // One transaction, request + product rows locked: two admins
        // approving concurrently cannot both pass the Pending/quantity
        // checks and double-assign the same stock, and a mid-flow
        // failure cannot leave stock decremented with no assignment.
        $result = DB::transaction(function () use ($request, $productRequest) {
            $productRequest = ProductRequest::lockForUpdate()->findOrFail($productRequest->id);

            if ($productRequest->status !== 'Pending') {
                return ['error' => 'This request has already been processed.'];
            }

            $product = $productRequest->product_id
                ? Product::lockForUpdate()->find($productRequest->product_id)
                : null;

            if (! $product) {
                $productRequest->update([
                    'status' => 'Approved',
                    'notes' => $request->get('notes'),
                ]);

                return ['success' => 'Unlisted product request approved.'];
            }

            if (! in_array($product->status, ['Available', 'In Stock']) || $product->employee_id) {
                return ['error' => $product->is_consumable
                    ? 'This consumable stock batch is no longer available.'
                    : 'This asset is no longer available.'];
            }

            $employee = $productRequest->user->employee;
            if (! $employee) {
                return ['error' => 'The requesting user does not have an employee profile. Please create one for '.$productRequest->user->name.' first.'];
            }

            if ($product->is_consumable) {
                $requestedQty = $productRequest->requested_quantity ?? 1;
                if ($requestedQty > $product->quantity) {
                    return ['error' => 'Cannot approve request. Available stock quantity is less than the requested quantity.'];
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
                    $newCode = $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

                    $assignedProduct = $product->replicate();
                    $assignedProduct->product_code = $newCode;
                    $assignedProduct->quantity = $requestedQty;
                    $assignedProduct->status = 'Assigned';
                    $assignedProduct->employee_id = $employee->id;
                    $assignedProduct->save();

                    // Re-link request to newly created/assigned product
                    $productRequest->product_id = $assignedProduct->id;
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

            // Claim + complete the request inside the same transaction.
            $productRequest->update([
                'status' => 'Approved',
                'notes' => $request->get('notes'),
            ]);

            return ['success' => 'Asset request approved successfully. Product '.($product->is_consumable ? $product->name : $product->product_code).' is now assigned to '.$employee->name.'.'];
        });

        if (isset($result['error'])) {
            return redirect()->back()->with('error', $result['error']);
        }

        return redirect()->route('requests.index')->with('success', $result['success']);
    }

    public function reject(Request $request, ProductRequest $productRequest)
    {
        // Atomic claim: only a still-Pending request can be rejected, so a
        // concurrent approve/reject pair cannot both take effect.
        $claimed = ProductRequest::where('id', $productRequest->id)
            ->where('status', 'Pending')
            ->update([
                'status' => 'Rejected',
                'notes' => $request->get('notes'),
            ]);

        if ($claimed === 0) {
            return redirect()->back()->with('error', 'This request has already been processed.');
        }

        return redirect()->route('requests.index')->with('success', 'Asset request rejected.');
    }
}
