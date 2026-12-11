<?php

namespace App\Services;

use App\Models\SongTrack;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class SongTrackManager
{
    public function __construct(private readonly MediaAssetManager $assets) {}

    public function create(array $attributes, UploadedFile $audio, string $collection): SongTrack
    {
        $file = $this->assets->store($audio, 'media/songs/'.$collection);
        try {
            return DB::transaction(fn () => SongTrack::query()->create($attributes + [
                'collection' => $collection,
                'audio_path' => $file['path'],
                'audio_mime_type' => $file['mime'],
                'audio_size' => $file['size'],
            ]));
        } catch (Throwable $error) {
            $this->assets->deleteIfUnreferenced([$file['path']]);
            throw $error;
        }
    }

    public function update(SongTrack $track, array $attributes, ?UploadedFile $audio = null): void
    {
        $newPath = null;
        $oldPath = null;
        if ($audio) {
            $file = $this->assets->store($audio, 'media/songs/'.$track->collection);
            $newPath = $file['path'];
            $attributes += [
                'audio_path' => $file['path'],
                'audio_mime_type' => $file['mime'],
                'audio_size' => $file['size'],
            ];
            $oldPath = $track->audio_path;
        }

        try {
            DB::transaction(fn () => $track->update($attributes));
        } catch (Throwable $error) {
            if ($newPath) $this->assets->deleteIfUnreferenced([$newPath]);
            throw $error;
        }
        if ($oldPath) $this->assets->deleteIfUnreferenced([$oldPath]);
    }

    public function delete(SongTrack $track): void
    {
        $path = $track->audio_path;
        DB::transaction(fn () => $track->delete());
        $this->assets->deleteIfUnreferenced([$path]);
    }
}
