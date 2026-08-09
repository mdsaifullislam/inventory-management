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
        if ($productRequest->status !== 'Pending') {
            return redirect()->back()->with('error', 'This request has already been processed.');
        }

        $product = $productRequest->product;
        if (!in_array($product->status, ['Available', 'In Stock']) || $product->employee_id) {
            return redirect()->back()->with('error', 'This asset is no longer available.');
        }

        $employee = $productRequest->user->employee;
        if (!$employee) {
            return redirect()->back()->with('error', 'The requesting user does not have an employee profile. Please create one for ' . $productRequest->user->name . ' first.');
        }

        // Update product to assigned status and link employee
        $product->update([
            'employee_id' => $employee->id,
            'status' => 'Assigned',
        ]);

        // Update request status
        $productRequest->update([
            'status' => 'Approved',
            'notes' => $request->get('notes'),
        ]);

        return redirect()->route('requests.index')->with('success', 'Asset request approved successfully. Product ' . $product->product_code . ' is now assigned to ' . $employee->name . '.');
    }

    public function reject(Request $request, ProductRequest $productRequest)
    {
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
