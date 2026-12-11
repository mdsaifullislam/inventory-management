<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $category = $this->route('category') ?? $this->route('category');

        return [
            'name' => ['required', 'string', 'max:255'],
            'prefix' => ['required', 'string', 'max:20', Rule::unique('categories', 'prefix')->ignore($category?->id)],
            'kind' => ['sometimes', Rule::in(Category::KINDS)],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
