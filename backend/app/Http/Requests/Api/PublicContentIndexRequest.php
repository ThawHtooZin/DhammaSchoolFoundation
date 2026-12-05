<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class PublicContentIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
            'search' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'per_page.integer' => 'Per-page must be an integer between 1 and 50.',
            'per_page.min' => 'Per-page must be an integer between 1 and 50.',
            'per_page.max' => 'Per-page must be an integer between 1 and 50.',
        ];
    }
}
