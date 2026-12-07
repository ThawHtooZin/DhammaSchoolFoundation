<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\ContentMedia;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ContentMediaManager
{
    public function create(Announcement|Activity $owner, array $attributes, Request $request): void
    {
        $this->persist($owner, $attributes, $request, true);
    }

    public function update(
        Announcement|Activity $owner,
        array $attributes,
        Request $request,
    ): void {
        $this->persist($owner, $attributes, $request, false);
    }

    private function persist(
        Announcement|Activity $owner,
        array $attributes,
        Request $request,
        bool $creating,
    ): void {
        $pathsToDelete = [];
        $newPaths = [];

        try {
            DB::transaction(function () use (
                $owner,
                $attributes,
                $request,
                $creating,
                &$pathsToDelete,
                &$newPaths,
            ): void {
                if ($creating) {
                    $owner->fill($attributes);
                    $owner->save();
                } else {
                    $owner->update($attributes);
                }

                $this->syncMedia($owner, $request, $pathsToDelete, $newPaths);
            });
        } catch (\Throwable $exception) {
            $this->deleteUnreferencedPaths($newPaths);
            throw $exception;
        }

        $this->deleteUnreferencedPaths($pathsToDelete);
    }

    public function deletePost(Announcement|Activity $owner): void
    {
        $paths = $owner->thumbnail ? [$owner->thumbnail] : [];
        if ($owner instanceof Activity && $owner->type === 'image' && $owner->file_url) {
            $paths[] = $owner->file_url;
        }

        DB::transaction(function () use ($owner, &$paths): void {
            foreach ($owner->media()->get() as $media) {
                if ($media->storage_path) {
                    $paths[] = $media->storage_path;
                }
                $media->delete();
            }

            $owner->delete();
        });

        $this->deleteUnreferencedPaths($paths);
    }

    private function selectedThumbnailPath(
        Announcement|Activity $owner,
        Request $request,
        array $newMediaByUpload,
        Collection $media,
    ): ?string {
        if ($request->exists('thumbnail_selection')) {
            $selection = (string) $request->input('thumbnail_selection');
            if (preg_match('/^existing:(\d+)$/', $selection, $matches)) {
                $selected = $media->firstWhere('id', (int) $matches[1]);

                return $selected?->kind === 'image' ? $selected->storage_path : null;
            }

            if (preg_match('/^upload:(\d+)$/', $selection, $matches)) {
                $selected = $newMediaByUpload[(int) $matches[1]] ?? null;

                return $selected?->kind === 'image' ? $selected->storage_path : null;
            }

            return null;
        }

        $thumbnail = $owner->thumbnail;
        $existing = $media->first(fn (ContentMedia $item): bool => $item->kind === 'image'
            && $item->storage_path === $thumbnail);

        return $existing?->storage_path;
    }

    private function syncMedia(
        Announcement|Activity $owner,
        Request $request,
        array &$pathsToDelete,
        array &$newPaths,
    ): void {
        $newMediaByUpload = [];
        $removeIds = array_map('intval', (array) $request->input('remove_media_ids', []));

        foreach ($owner->media()->whereIn('id', $removeIds)->get() as $media) {
            if ($media->storage_path) {
                $pathsToDelete[] = $media->storage_path;
            }
            $media->delete();
        }

        $diskDirectory = $owner instanceof Announcement ? 'announcements' : 'activities';
        $files = $request->file('media_files', []);
        foreach (is_array($files) ? $files : [] as $index => $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $path = $file->store($diskDirectory, 'public');
            if (! is_string($path) || $path === '') {
                throw new RuntimeException('An attachment could not be stored.');
            }
            $newPaths[] = $path;

            $newMediaByUpload[$index] = $owner->media()->create([
                'kind' => str_starts_with($file->getMimeType() ?? '', 'image/') ? 'image' : 'video',
                'storage_path' => $path,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'sort_order' => 0,
            ]);
        }

        if ($owner instanceof Activity) {
            $externalUrl = trim((string) $request->input('file_url', ''));
            if ($externalUrl !== ''
                && ! $owner->media()
                    ->where('external_url', $externalUrl)
                    ->exists()) {
                $owner->media()->create([
                    'kind' => 'video',
                    'external_url' => $externalUrl,
                    'sort_order' => 0,
                ]);
            }
        }

        $media = $owner->media()->get();
        $order = (array) $request->input('media_order', []);
        $media = $media->sort(function (ContentMedia $left, ContentMedia $right) use ($order, $newMediaByUpload): int {
            $leftToken = $this->orderToken($left, $newMediaByUpload);
            $rightToken = $this->orderToken($right, $newMediaByUpload);
            $leftOrder = array_key_exists($leftToken, $order) ? (int) $order[$leftToken] : (int) $left->sort_order;
            $rightOrder = array_key_exists($rightToken, $order) ? (int) $order[$rightToken] : (int) $right->sort_order;

            return [$leftOrder, (int) $left->id] <=> [$rightOrder, (int) $right->id];
        })->values();

        foreach ($media as $position => $attachment) {
            $attachment->sort_order = $position;
            $attachment->save();
        }

        $selectedPath = $this->selectedThumbnailPath($owner, $request, $newMediaByUpload, $media);
        $owner->thumbnail = $selectedPath;

        if ($owner instanceof Activity) {
            $first = $media->first();
            $owner->type = $first?->kind ?? 'image';
            $owner->file_url = $first?->external_url ?? $first?->storage_path;
        }

        $owner->save();
    }

    private function orderToken(ContentMedia $media, array $newMediaByUpload): string
    {
        foreach ($newMediaByUpload as $index => $newMedia) {
            if ($newMedia->is($media)) {
                return "upload:{$index}";
            }
        }

        return "existing:{$media->id}";
    }

    private function deleteUnreferencedPaths(array $paths): void
    {
        foreach (array_unique($paths) as $path) {
            if (ContentMedia::query()->where('storage_path', $path)->exists()) {
                continue;
            }

            $disk = Storage::disk('public');
            if ($disk->exists($path) && ! $disk->delete($path)) {
                throw new RuntimeException('A removed content media file could not be deleted.');
            }
        }
    }
}
