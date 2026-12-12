<?php

namespace App\Http\Requests\Admin;

use App\Services\MediaUploadLimits;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGradeSongRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'grade_id' => ['required', 'integer', Rule::exists('grades', 'id')->where('is_active', true)],
            'title_en' => ['required', 'string', 'max:255'],
            'audio' => ['required', 'file', 'mimes:mp3,m4a,ogg,wav', 'max:'.app(MediaUploadLimits::class)->maxKilobytes()],
        ];
    }
}
