<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ValidatesContentMedia;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAnnouncementRequest extends FormRequest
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
            'content' => ['required', 'string', 'max:20000'],
            'media_files' => ['sometimes', 'array', 'max:20'],
            'media_files.*' => ['file'],
            'media_order' => ['sometimes', 'array'],
            'media_order.*' => ['integer', 'min:0'],
            'thumbnail_selection' => ['nullable', 'string', 'max:64'],
            'remove_media_ids' => ['sometimes', 'array'],
            'remove_media_ids.*' => ['integer', 'min:1'],
            'status' => ['required', 'boolean'],
            'publish_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'media_files.max' => 'A post can contain no more than 20 attachments.',
        ];
    }
}
