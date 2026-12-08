<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->isSupplier() || auth()->user()->isAdmin());
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:220'],
            'sku' => ['required', 'string', 'max:80', Rule::unique('products', 'sku')->ignore($productId)],
            'brand' => ['nullable', 'string', 'max:100'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:10000'],
            'unit' => ['required', 'string', 'max:40'],
            'regular_price' => ['required', 'numeric', 'min:0.01', 'max:9999999'],
            'moq' => ['required', 'integer', 'min:1', 'max:1000000'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:10000000'],
            'hsn_code' => ['nullable', 'string', 'max:20'],
            'gst_rate' => ['required', 'numeric', 'min:0', 'max:28'],
            'lead_time_days' => ['required', 'integer', 'min:1', 'max:180'],
            'is_active' => ['nullable', 'boolean'],
            'spec_keys' => ['nullable', 'array'],
            'spec_keys.*' => ['nullable', 'string', 'max:100'],
            'spec_values' => ['nullable', 'array'],
            'spec_values.*' => ['nullable', 'string', 'max:200'],
            'slabs' => ['nullable', 'array'],
            'slabs.*.min_qty' => ['required_with:slabs.*.unit_price', 'integer', 'min:1'],
            'slabs.*.max_qty' => ['nullable', 'integer', 'min:1'],
            'slabs.*.unit_price' => ['required_with:slabs.*.min_qty', 'numeric', 'min:0.01'],
            'images' => ['nullable', 'array', 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ];
    }
}
