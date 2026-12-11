<?php

namespace App\Http\Requests\Admin;

use App\Services\MediaUploadLimits;

class UpdateGradeSongRequest extends StoreGradeSongRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['audio'] = ['nullable', 'file', 'mimes:mp3,m4a,ogg,wav', 'max:'.app(MediaUploadLimits::class)->maxKilobytes()];

        return $rules;
    }
}
