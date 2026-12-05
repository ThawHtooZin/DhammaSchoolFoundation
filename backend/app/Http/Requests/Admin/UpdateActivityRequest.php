<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'type' => ['required', Rule::in(['image', 'video'])],
            'image_file' => ['exclude_unless:type,image', 'nullable', 'image', 'max:5120'],
            'file_url' => ['exclude_unless:type,video', 'nullable', 'url', 'max:2048'],
            'remove_image' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'image_file.max' => 'Image must be 5 MB or smaller.',
        ];
    }
}
