<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'delivery_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:32'],
            'address' => ['required', 'string', 'max:5000'],
            'township' => ['required', 'string', 'max:255'],
            'items' => ['prohibited'],
            'cart_id' => ['prohibited'],
            'subtotal' => ['prohibited'],
            'total_amount' => ['prohibited'],
        ];
    }
}
