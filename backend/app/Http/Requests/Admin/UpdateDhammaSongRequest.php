<?php

namespace App\Http\Requests\Admin;

use App\Models\SongTrack;
use App\Services\MediaUploadLimits;

class UpdateDhammaSongRequest extends StoreDhammaSongRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['audio'] = ['nullable', 'file', 'mimes:mp3,m4a,ogg,wav', 'max:'.app(MediaUploadLimits::class)->maxKilobytes()];
        return $rules;
    }

    public function after(): array
    {
        return [function ($validator): void {
            $track = $this->route('songTrack');
            if ($this->boolean('is_published') && ! $this->hasFile('audio') && ! ($track instanceof SongTrack && $track->audio_path)) {
                $validator->errors()->add('audio', 'An audio file is required before publishing this song.');
            }
        }];
    }
}
