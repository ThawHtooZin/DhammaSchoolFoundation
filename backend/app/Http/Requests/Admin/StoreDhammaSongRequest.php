<?php

namespace App\Http\Requests\Admin;

use App\Support\YouTubeUrl;
use Illuminate\Foundation\Http\FormRequest;

class StoreDhammaSongRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title_en' => ['required', 'string', 'max:255'],
            'description_en' => ['nullable', 'string', 'max:1000'],
            'youtube_url' => [
                'required',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! is_string($value) || YouTubeUrl::normalize($value) === null) {
                        $fail('Enter a valid YouTube video URL.');
                    }
                },
            ],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
