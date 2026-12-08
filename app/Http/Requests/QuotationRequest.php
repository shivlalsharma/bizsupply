<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuotationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isSupplier();
    }

    public function rules(): array
    {
        return [
            'offered_unit_price' => ['required', 'numeric', 'min:0.01', 'max:9999999'],
            'available_quantity' => ['required', 'integer', 'min:1', 'max:10000000'],
            'shipping_charge' => ['nullable', 'numeric', 'min:0', 'max:999999'],
            'delivery_days' => ['required', 'integer', 'min:1', 'max:180'],
            'valid_until' => ['required', 'date', 'after_or_equal:today'],
            'terms_conditions' => ['nullable', 'string', 'max:4000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
