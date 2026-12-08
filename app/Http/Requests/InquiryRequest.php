<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isBuyer();
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'requested_quantity' => ['required', 'integer', 'min:1', 'max:10000000'],
            'target_price' => ['nullable', 'numeric', 'min:0.01', 'max:9999999'],
            'delivery_city' => ['nullable', 'string', 'max:100'],
            'delivery_state' => ['nullable', 'string', 'max:100'],
            'requirements' => ['nullable', 'string', 'max:3000'],
        ];
    }
}
