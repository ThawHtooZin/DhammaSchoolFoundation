<?php

namespace App\Services;

use App\Models\GalleryPhoto;
use App\Models\MagazineIssue;
use App\Models\SongTrack;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MediaFileResponse
{
    public function make(string $mediaType, int $mediaId, ?string $variant = null, bool $download = false): BinaryFileResponse
    {
        [$path, $mime, $filename] = match ($mediaType) {
            'photo' => $this->photo($mediaId),
            'magazine' => $this->magazine($mediaId, 'pdf'),
            'cover' => $this->magazine($mediaId, 'cover'),
            'song' => $this->song($mediaId, $variant),
            default => abort(404),
        };

        $disk = Storage::disk('public');
        abort_unless($disk->exists($path), 404);
        $fullPath = $disk->path($path);
        abort_unless(is_file($fullPath) && is_readable($fullPath), 404);

        $headers = [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, private',
            'Accept-Ranges' => 'bytes',
        ];

        return $download
            ? response()->download($fullPath, $filename, $headers)
            : response()->file($fullPath, $headers);
    }

    private function photo(int $id): array
    {
        $photo = GalleryPhoto::query()->with('album')->findOrFail($id);
        abort_unless((bool) $photo->album?->is_published, 404);

        return [$photo->storage_path, $photo->mime_type, 'gallery-photo-'.$photo->id.'.'.$this->extension($photo->mime_type)];
    }

    private function magazine(int $id, string $variant): array
    {
        $issue = MagazineIssue::query()->findOrFail($id);
        abort_unless((bool) $issue->is_published, 404);
        $path = $variant === 'cover' ? $issue->cover_path : $issue->pdf_path;
        abort_unless(is_string($path) && $path !== '', 404);
        $disk = Storage::disk('public');
        abort_unless($disk->exists($path), 404);
        $mime = $variant === 'cover' ? (mime_content_type($disk->path($path)) ?: 'image/jpeg') : 'application/pdf';
        $slug = Str::slug($issue->title_en ?: 'magazine-issue');

        return [$path, $mime, $variant === 'cover' ? $slug.'-cover.'.$this->extension($mime) : $slug.'.pdf'];
    }

    private function song(int $id, ?string $variant): array
    {
        $song = SongTrack::query()->findOrFail($id);
        abort_unless((bool) $song->is_published, 404);
        abort_unless(($variant === 'grade' && $song->collection === 'grade') || ($variant === 'dhamma' && $song->collection === 'dhamma'), 404);
        if ($song->collection === 'grade') {
            $song->loadMissing('schoolClass');
            abort_unless((bool) $song->schoolClass?->is_active, 404);
        }
        $slug = Str::slug($song->title_en ?: 'song');

        return [$song->audio_path, $song->audio_mime_type, $slug.'.'.$this->extension($song->audio_mime_type)];
    }

    private function extension(string $mime): string
    {
        return match ($mime) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            'application/pdf' => 'pdf',
            'audio/mp4', 'audio/x-m4a' => 'm4a',
            'audio/ogg' => 'ogg',
            'audio/wav', 'audio/x-wav' => 'wav',
            'audio/mpeg' => 'mp3',
            default => 'jpg',
        };
    }
}
