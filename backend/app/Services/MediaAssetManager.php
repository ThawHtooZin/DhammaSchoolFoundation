<?php

namespace App\Services;

use App\Models\GalleryPhoto;
use App\Models\MagazineIssue;
use App\Models\SongTrack;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class MediaAssetManager
{
    public function store(UploadedFile $file, string $directory): array
    {
        $path = $file->store($directory, 'public');
        if (! is_string($path) || $path === '') {
            throw new RuntimeException('The media file could not be stored.');
        }

        return [
            'path' => $path,
            'mime' => $file->getMimeType() ?: 'application/octet-stream',
            'size' => (int) $file->getSize(),
        ];
    }

    public function deleteIfUnreferenced(array $paths): void
    {
        $disk = Storage::disk('public');
        foreach (array_unique(array_filter($paths)) as $path) {
            $referenced = GalleryPhoto::query()->where('storage_path', $path)->exists()
                || MagazineIssue::query()->where('pdf_path', $path)->orWhere('cover_path', $path)->exists()
                || SongTrack::query()->where('audio_path', $path)->exists();
            if (! $referenced && $disk->exists($path) && ! $disk->delete($path)) {
                throw new RuntimeException('A replaced or removed media file could not be deleted.');
            }
        }
    }
}
