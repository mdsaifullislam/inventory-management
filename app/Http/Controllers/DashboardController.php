<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ItemType;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->isEmployee()) {
            $employee = auth()->user()->employee;
            $assignedCount = $employee ? Product::where('employee_id', $employee->id)->count() : 0;
            $pendingRequestsCount = \App\Models\ProductRequest::where('user_id', auth()->id())->where('status', 'Pending')->count();
            $approvedRequestsCount = \App\Models\ProductRequest::where('user_id', auth()->id())->where('status', 'Approved')->count();
            $requestableCount = Product::whereIn('status', ['Available', 'In Stock'])->whereNull('employee_id')->count();

            $recentRequests = \App\Models\ProductRequest::where('user_id', auth()->id())
                ->with(['product.category', 'product.warehouse'])
                ->latest()
                ->take(5)
                ->get();

            $recentAssigned = $employee 
                ? Product::where('employee_id', $employee->id)->with(['category', 'warehouse'])->latest()->take(5)->get()
                : collect();

            return view('dashboard_employee', compact(
                'assignedCount', 
                'pendingRequestsCount', 
                'approvedRequestsCount', 
                'requestableCount', 
                'recentRequests', 
                'recentAssigned'
            ));
        }

        // 1. Assets (hardware: all products except licenses, accessories, consumables, components)
        $assetsCount = Product::where(function ($query) {
            $query->whereNull('category_id')
                ->orWhereHas('category', function ($q) {
                    $q->where('name', 'not like', '%licen%')
                      ->where('name', 'not like', '%accessor%')
                      ->where('name', 'not like', '%consum%')
                      ->where('name', 'not like', '%component%');
                });
        })->count();

        // 2. Licenses
        $licensesCount = Product::whereHas('category', function ($q) {
            $q->where('name', 'like', '%licen%');
        })->count();

        // 3. Accessories
        $accessoriesCount = Product::whereHas('category', function ($q) {
            $q->where('name', 'like', '%accessor%');
        })->count();

        // 4. Consumables
        $consumablesCount = Product::whereHas('category', function ($q) {
            $q->where('name', 'like', '%consum%');
        })->count();

        // 5. Components
        $componentsCount = Product::whereHas('category', function ($q) {
            $q->where('name', 'like', '%component%');
        })->count();

        // 6. People (Employees)
        $peopleCount = \App\Models\Employee::count();

        // Status breakdown for the chart
        $statusBreakdown = Product::select('status', \Illuminate\Support\Facades\DB::raw('count(*) as count'))
            ->groupBy('status')
            ->orderBy('count', 'desc')
            ->get();

        // Recent activity: last 10 products created/updated
        $recentActivity = Product::with(['employee', 'creator', 'category'])
            ->latest('updated_at')
            ->take(10)
            ->get();

        // Low stock alerts: group by item_type_id, count/sum available stock, check against reorder_level
        $lowStockAlerts = Product::join('item_types', 'products.item_type_id', '=', 'item_types.id')
            ->select('item_types.name as name')
            ->selectRaw('SUM(CASE WHEN products.status IN ("Available", "In Stock") AND products.employee_id IS NULL THEN products.quantity ELSE 0 END) as available_count')
            ->selectRaw('MAX(products.reorder_level) as reorder_level')
            ->selectRaw('MAX(products.safety_stock) as safety_stock')
            ->groupBy('item_types.id', 'item_types.name')
            ->get()
            ->filter(function ($item) {
                return $item->reorder_level > 0 && $item->available_count <= $item->reorder_level;
            });

        $totals = [
            'assets' => $assetsCount,
            'licenses' => $licensesCount,
            'accessories' => $accessoriesCount,
            'consumables' => $consumablesCount,
            'components' => $componentsCount,
            'people' => $peopleCount,
        ];

        return view('dashboard', compact('totals', 'statusBreakdown', 'recentActivity', 'lowStockAlerts'));
    }
}
