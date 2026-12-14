<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['required', 'array:item_id,variant_id,quantity'],
            'items.*.item_id' => [
                'required_without:items.*.variant_id',
                'nullable',
                'integer',
                Rule::exists('items', 'id')->where('is_active', true),
            ],
            'items.*.variant_id' => ['nullable', 'integer', Rule::exists('item_variants', 'id')->where('is_active', true)],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'delivery_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:32'],
            'address' => ['required', 'string', 'max:5000'],
            'township' => ['required', 'string', 'max:255'],
        ];
    }
}
