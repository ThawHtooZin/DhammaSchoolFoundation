<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:20000'],
            'image' => ['nullable', 'image', 'max:5120'],
            'status' => ['required', 'boolean'],
            'publish_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.max' => 'Image must be 5 MB or smaller.',
        ];
    }
}
