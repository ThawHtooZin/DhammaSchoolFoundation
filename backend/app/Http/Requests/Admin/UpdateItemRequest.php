<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['present', 'nullable', 'integer', 'exists:categories,id'],
            'option_groups' => ['nullable', 'array'],
            'option_groups.*.name' => ['required', 'string', 'max:80'],
            'option_groups.*.values' => ['required', 'array', 'min:1'],
            'option_groups.*.values.*.name' => ['required', 'string', 'max:80'],
            'option_groups.*.values.*.thumbnail' => ['nullable', 'image', 'max:5120'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.option_values' => ['sometimes', 'array'],
            'variants.*.price' => ['required', 'integer', 'min:1'],
            'variants.*.stock_quantity' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'variants.*.is_default' => ['sometimes', 'boolean'],
            'variants.*.is_active' => ['sometimes', 'boolean'],
            'variants.*.replace_images' => ['sometimes', 'boolean'],
            'variants.*.images' => ['nullable', 'array', 'max:20'],
            'variants.*.images.*' => ['image', 'max:5120'],
            'variants.*.keep_image_ids' => ['nullable', 'array'],
            'variants.*.keep_image_ids.*' => ['integer'],
            'variants.*.image_order' => ['sometimes', 'array'],
            'variants.*.image_order.*' => ['string', 'max:40'],
        ];
    }

    public function messages(): array
    {
        return [
            'option_groups.*.values.*.thumbnail.max' => 'Option image must be 5 MB or smaller.',
            'variants.*.images.*.max' => 'Variant images must be 5 MB or smaller.',
        ];
    }
}
