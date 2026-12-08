<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isBuyer();
    }

    public function rules(): array
    {
        return [
            'shipping_address_id' => ['nullable', 'integer', 'exists:addresses,id'],
            'contact_name' => ['required_without:shipping_address_id', 'nullable', 'string', 'max:120'],
            'contact_phone' => ['required_without:shipping_address_id', 'nullable', 'string', 'max:20'],
            'address_line_1' => ['required_without:shipping_address_id', 'nullable', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required_without:shipping_address_id', 'nullable', 'string', 'max:100'],
            'state' => ['required_without:shipping_address_id', 'nullable', 'string', 'max:100'],
            'postal_code' => ['required_without:shipping_address_id', 'nullable', 'string', 'max:15'],
            'payment_method' => ['required', Rule::in(['bank_transfer', 'neft_rtgs', 'upi', 'credit_terms', 'cheque'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
