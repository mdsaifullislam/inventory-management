<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'prefix' => ['required', 'string', 'max:20', 'unique:categories,prefix'],
            'kind' => ['sometimes', Rule::in(Category::KINDS)],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
