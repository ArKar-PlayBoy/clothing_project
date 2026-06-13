<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:products,slug'],
            'description' => ['nullable', 'string'],
            'story' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_price' => ['nullable', 'numeric', 'min:0', 'gte:price'],
            'sku' => ['required', 'string', 'max:100', 'unique:products,sku'],
            'brand_id' => ['required', 'exists:brands,id'],
            'collection_id' => ['nullable', 'exists:collections,id'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }
}
