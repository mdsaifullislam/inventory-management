<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->input('category_id');
        $category = \App\Models\Category::find($categoryId);
        $isLicense = $category && $category->isLicense();

        return [
            'product_code' => ['nullable', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'brand' => $isLicense ? ['nullable', 'string', 'max:255'] : ['required', 'string', 'max:255'],
            'model' => $isLicense ? ['nullable', 'string', 'max:255'] : ['required', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'warehouse_id' => $isLicense ? ['nullable', 'exists:warehouses,id'] : ['required', 'exists:warehouses,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'item_type_id' => $isLicense ? ['nullable', 'exists:item_types,id'] : ['required', 'exists:item_types,id'],
            'status' => $isLicense ? ['nullable', Rule::in(['Available', 'Assigned', 'Maintenance', 'Damaged', 'Disposed', 'In Stock', 'Reserved'])] : ['required', Rule::in(['Available', 'Assigned', 'Maintenance', 'Damaged', 'Disposed', 'In Stock', 'Reserved'])],
            'purchase_date' => ['nullable', 'date'],
            'purchase_price' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'safety_stock' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'reorder_level' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'employee_id' => ['nullable', 'exists:employees,id'],
            'custom_fields' => ['nullable', 'array', 'max:50'],
            // Strings from HTML forms, but accept JSON numbers too
            // (e.g. seats: 5) instead of rejecting non-string scalars.
            'custom_fields.*' => ['nullable', function ($attribute, $value, $fail) {
                if (! is_string($value) && ! is_numeric($value)) {
                    $fail('The :attribute must be a string or number.');
                } elseif (strlen((string) $value) > 1000) {
                    $fail('The :attribute must not be greater than 1000 characters.');
                }
            }],
            'is_consumable' => ['nullable', 'boolean'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:1000000'],
        ];
    }
}
