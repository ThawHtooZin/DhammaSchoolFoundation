<?php

namespace App\Http\Requests\Admin;

use App\Services\MediaUploadLimits;
use Illuminate\Foundation\Http\FormRequest;

class StoreDhammaSongRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title_en' => ['required', 'string', 'max:255'],
            'title_my' => ['required', 'string', 'max:255'],
            'description_en' => ['nullable', 'string', 'max:1000'],
            'description_my' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
            'audio' => ['required', 'file', 'mimes:mp3,m4a,ogg,wav', 'max:'.app(MediaUploadLimits::class)->maxKilobytes()],
        ];
    }
}
