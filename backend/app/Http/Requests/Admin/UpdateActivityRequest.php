<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Support\YouTubeUrl;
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
            'file_url' => [
                'exclude_unless:type,video',
                'nullable',
                'url',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value !== null && YouTubeUrl::normalize((string) $value) === null) {
                        $fail('The file URL must be a valid YouTube URL.');
                    }
                },
            ],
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
