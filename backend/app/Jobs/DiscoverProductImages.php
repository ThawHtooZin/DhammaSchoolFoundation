<?php

namespace App\Jobs;

use App\Models\Item;
use App\Models\ItemImage;
use App\Services\ProductImageOptimizationService;
use App\Services\ProductImageProcessor;
use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DiscoverProductImages implements ShouldQueue
{
    use Batchable, Queueable;

    public int $tries = 3;

    public int $timeout = 60;

    public function __construct(public string $type, public int $afterId = 0) {}

    public function handle(ProductImageOptimizationService $images): void
    {
        $batch = $this->batch();
        if (! $batch || $batch->cancelled()) {
            return;
        }

        $rows = $this->type === 'variants'
            ? ItemImage::query()->where('id', '>', $this->afterId)->orderBy('id')->limit(100)->get(['id', 'image_path'])
            : Item::withTrashed()->where('id', '>', $this->afterId)->orderBy('id')->limit(100)->get(['id', 'options']);

        $paths = [];
        foreach ($rows as $row) {
            if ($row instanceof ItemImage) {
                $paths[] = $row->image_path;
            } else {
                foreach (($row->options ?? []) as $values) {
                    foreach ($values as $value) {
                        $paths[] = $value['thumbnail_path'] ?? null;
                    }
                }
            }
        }

        $jobs = [];
        foreach (array_unique(array_filter($paths, 'is_string')) as $path) {
            if ($path === '') {
                continue;
            }
            $record = $images->record($path);
            if ($record->status !== 'ready' || $record->recipe_version !== ProductImageProcessor::RECIPE_VERSION) {
                $jobs[] = new OptimizeProductImage($record->id);
            }
        }
        if ($rows->count() === 100) {
            $jobs[] = new self($this->type, $rows->last()->id);
        }
        if ($jobs !== []) {
            $batch->add($jobs);
        }
    }
}
