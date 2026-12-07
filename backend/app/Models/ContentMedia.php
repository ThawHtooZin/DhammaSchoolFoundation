<?php

namespace App\Models;

use App\Support\YouTubeUrl;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

#[Fillable([
    'kind',
    'storage_path',
    'external_url',
    'mime_type',
    'file_size',
    'sort_order',
])]
class ContentMedia extends Model
{
    public function owner(): MorphTo
    {
        return $this->morphTo();
    }

    public function url(): ?string
    {
        if ($this->storage_path) {
            $disk = Storage::disk('public');

            return $disk->exists($this->storage_path)
                ? url($disk->url($this->storage_path))
                : null;
        }

        if ($this->kind === 'video' && is_string($this->external_url)) {
            return YouTubeUrl::normalize($this->external_url) ? $this->external_url : null;
        }

        return null;
    }

    protected static function booted(): void
    {
        static::saving(function (ContentMedia $media): void {
            $hasStoredPath = is_string($media->storage_path) && $media->storage_path !== '';
            $hasExternalUrl = is_string($media->external_url) && $media->external_url !== '';

            if ($hasStoredPath === $hasExternalUrl) {
                throw new InvalidArgumentException('A media attachment must have exactly one source.');
            }

            if ($hasExternalUrl
                && ($media->kind !== 'video' || YouTubeUrl::normalize($media->external_url) === null)) {
                throw new InvalidArgumentException('External media must be a supported YouTube video URL.');
            }

            if (! in_array($media->kind, ['image', 'video'], true) || (int) $media->sort_order < 0) {
                throw new InvalidArgumentException('Media kind and order are invalid.');
            }
        });
    }
}
