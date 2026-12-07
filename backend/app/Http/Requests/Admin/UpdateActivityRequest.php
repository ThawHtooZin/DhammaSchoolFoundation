<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Support\YouTubeUrl;
use Illuminate\Validation\Rule;
use App\Http\Requests\Admin\Concerns\ValidatesContentMedia;

class UpdateActivityRequest extends FormRequest
{
    use ValidatesContentMedia;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'type' => ['nullable', Rule::in(['image', 'video'])],
            'media_files' => ['sometimes', 'array', 'max:20'],
            'media_files.*' => ['file'],
            'media_order' => ['sometimes', 'array'],
            'media_order.*' => ['integer', 'min:0'],
            'thumbnail_selection' => ['nullable', 'string', 'max:64'],
            'remove_media_ids' => ['sometimes', 'array'],
            'remove_media_ids.*' => ['integer', 'min:1'],
            'file_url' => [
                'nullable',
                'url',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value !== null && YouTubeUrl::normalize((string) $value) === null) {
                        $fail('The file URL must be a valid YouTube URL.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'media_files.max' => 'A post can contain no more than 20 attachments.',
        ];
    }
}
