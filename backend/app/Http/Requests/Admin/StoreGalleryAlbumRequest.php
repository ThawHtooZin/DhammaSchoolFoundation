<?php

namespace App\Http\Requests\Admin;

use App\Services\MediaUploadLimits;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\GalleryAlbum;

class StoreGalleryAlbumRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title_en' => ['required', 'string', 'max:255'],
            'title_my' => ['required', 'string', 'max:255'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'description_my' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
            'photos' => ['nullable', 'array', 'max:100'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:'.app(MediaUploadLimits::class)->maxKilobytes(5 * 1024 * 1024)],
            'captions_en' => ['nullable', 'array'],
            'captions_en.*' => ['nullable', 'string', 'max:1000'],
            'captions_my' => ['nullable', 'array'],
            'captions_my.*' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function after(): array
    {
        return [function ($validator): void {
            $album = $this->route('galleryAlbum');
            $hasPhotos = $this->hasFile('photos') || ($album instanceof GalleryAlbum && $album->photos()->exists());
            if ($this->boolean('is_published') && ! $hasPhotos) {
                $validator->errors()->add('photos', 'Add at least one photo before publishing this album.');
            }
        }];
    }
}
