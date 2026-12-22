<?php

namespace App\Services;

use App\Models\OrganizationChartMember;
use App\Models\TotProfile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class PublicDirectoryManager
{
    public function save(Model $model, array $attributes, ?UploadedFile $photo, string $folder, bool $removePhoto = false): void
    {
        $oldPath = $model->photo_path;
        $newPath = null;
        if ($photo) {
            $newPath = $photo->store($folder, 'public');
            if (! is_string($newPath) || $newPath === '') {
                throw new RuntimeException('The photo could not be stored.');
            }
            $attributes['photo_path'] = $newPath;
        } elseif ($removePhoto) {
            $attributes['photo_path'] = null;
        }

        try {
            DB::transaction(function () use ($model, $attributes): void {
                $model->fill($attributes)->save();
            });
        } catch (Throwable $error) {
            if ($newPath) {
                $this->deleteUnusedPhoto($newPath);
            }

            throw $error;
        }

        if ($oldPath !== $model->photo_path) {
            $this->deleteUnusedPhoto($oldPath);
        }
    }

    public function delete(Model $model): void
    {
        $path = $model->photo_path;
        $model->delete();
        $this->deleteUnusedPhoto($path);
    }

    public function reorder(Builder $query, array $ids): void
    {
        DB::transaction(function () use ($query, $ids): void {
            $records = $query->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $requested = array_map('intval', $ids);
            if (count($requested) !== $records->count() || count(array_unique($requested)) !== count($requested)
                || array_diff($requested, $records->keys()->all()) !== []) {
                throw ValidationException::withMessages(['order' => 'The list changed. Reload the page and try again.']);
            }

            foreach ($requested as $order => $id) {
                $records->get($id)->update(['sort_order' => $order]);
            }
        });
    }

    private function deleteUnusedPhoto(?string $path): void
    {
        if (! $path || TotProfile::query()->where('photo_path', $path)->exists()
            || OrganizationChartMember::query()->where('photo_path', $path)->exists()) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
