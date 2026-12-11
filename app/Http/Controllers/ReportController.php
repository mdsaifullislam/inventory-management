<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ItemType;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index()
    {
        $totals = [
            'products' => Product::count(),
            'warehouses' => Warehouse::count(),
            'categories' => Category::count(),
            'item_types' => ItemType::count(),
        ];

        $inventoryByWarehouse = Warehouse::withCount('products')->get();
        $inventoryByCategory = Category::withCount('products')->get();
        $inventoryByItemType = ItemType::withCount('products')->get();

        return view('reports.index', compact('totals', 'inventoryByWarehouse', 'inventoryByCategory', 'inventoryByItemType'));
    }

    public function export()
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="inventory-export.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Product Code', 'Name', 'Brand', 'Model', 'Warehouse', 'Category', 'Item Type', 'Status', 'Purchase Date', 'Purchase Price']);

            // lazyById() streams in id-ordered chunks instead of loading
            // every product into memory; ordering by id keeps page
            // boundaries stable if rows change during a long export
            // (plain lazy() offset paging can skip/duplicate rows).
            foreach (Product::with(['warehouse', 'category', 'itemType'])->lazyById() as $product) {
                fputcsv($file, array_map(
                    fn ($value) => $this->neutraliseCsvCell($value),
                    [
                        $product->product_code,
                        $product->name,
                        $product->brand,
                        $product->model,
                        $product->warehouse?->name,
                        $product->category?->name,
                        $product->itemType?->name,
                        $product->status,
                        $product->purchase_date?->format('Y-m-d'),
                        $product->purchase_price,
                    ]
                ));
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    /**
     * Stop spreadsheet apps executing a cell as a formula: a text cell whose
     * first character is one of = + - @ (or a leading tab/CR smuggling one
     * past a naive check) is prefixed with a single quote. Numeric values
     * (e.g. purchase_price) are left untouched.
     */
    private function neutraliseCsvCell(mixed $value): mixed
    {
        if (is_string($value) && $value !== '') {
            // Some spreadsheet apps trim leading whitespace before
            // evaluating, so probe past it. Genuinely numeric strings
            // (e.g. a legacy negative price from PDO) stay numeric.
            $probe = ltrim($value, " \t\r\n");
            if ($probe !== '' && str_contains('=+-@', $probe[0]) && ! is_numeric(trim($value))) {
                return "'" . $value;
            }
        }

        return $value;
    }
}
