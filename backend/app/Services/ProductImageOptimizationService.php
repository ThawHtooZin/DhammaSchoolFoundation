<?php

namespace App\Services;

use App\Jobs\DiscoverProductImages;
use App\Jobs\OptimizeProductImage;
use App\Models\Item;
use App\Models\ProductImageOptimization;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use stdClass;
use Throwable;

class ProductImageOptimizationService
{
    public const BATCH_NAME = 'product-image-optimization';

    /** @var array<string, array|null> */
    private array $variantsByPath = [];

    public function record(string $path): ProductImageOptimization
    {
        return ProductImageOptimization::query()->firstOrCreate(['source_path' => $path]);
    }

    public function queueAfterCommit(string $path): void
    {
        DB::afterCommit(function () use ($path): void {
            try {
                $record = $this->record($path);
                if ($record->status !== 'ready' || $record->recipe_version !== ProductImageProcessor::RECIPE_VERSION) {
                    OptimizeProductImage::dispatch($record->id)->onQueue('product-images');
                }
            } catch (Throwable $exception) {
                report($exception);
            }
        });
    }

    public function optimize(int $id, ProductImageProcessor $processor): void
    {
        $claimed = ProductImageOptimization::query()->whereKey($id)
            ->where(fn ($query) => $query->where('status', '!=', 'ready')
                ->orWhereNull('recipe_version')->orWhere('recipe_version', '!=', ProductImageProcessor::RECIPE_VERSION))
            ->where(fn ($query) => $query->where('status', '!=', 'processing')
                ->orWhere('updated_at', '<=', now()->subSeconds(90)))
            ->update(['status' => 'processing', 'error' => null, 'updated_at' => now()]);

        if (! $claimed) {
            return;
        }

        $record = ProductImageOptimization::query()->findOrFail($id);

        try {
            $hash = $processor->sourceHash($record->source_path);
            $shared = ProductImageOptimization::query()->where('source_hash', $hash)
                ->where('recipe_version', ProductImageProcessor::RECIPE_VERSION)
                ->where('status', 'ready')->first();
            $variants = $shared?->variants;
            if (! $this->hasFiles($variants)) {
                $variants = $processor->process($record->source_path, $hash);
            }

            $record->update([
                'source_hash' => $hash,
                'recipe_version' => ProductImageProcessor::RECIPE_VERSION,
                'variants' => $variants,
                'status' => 'ready',
                'error' => null,
            ]);
        } catch (Throwable $exception) {
            $record->update(['status' => 'failed', 'error' => mb_substr($exception->getMessage(), 0, 500)]);

            throw $exception;
        }
    }

    private function hasFiles(?array $variants): bool
    {
        if (! isset($variants['thumbnail'], $variants['display'], $variants['zoom'])) {
            return false;
        }

        foreach ($variants as $variant) {
            if (! isset($variant['path']) || ! Storage::disk('public')->exists($variant['path'])) {
                return false;
            }
        }

        return true;
    }

    public function startBulk(): bool
    {
        return (bool) Cache::lock('product-image-bulk-start', 15)->get(function (): bool {
            if ($this->activeBatch()) {
                return false;
            }

            Bus::batch([new DiscoverProductImages('variants'), new DiscoverProductImages('options')])
                ->name(self::BATCH_NAME)->allowFailures()->onQueue('product-images')->dispatch();

            return true;
        });
    }

    public function latestBatch(): ?stdClass
    {
        return DB::table('job_batches')->where('name', self::BATCH_NAME)
            ->orderByDesc('created_at')->orderByDesc('id')->first();
    }

    public function activeBatch(): ?stdClass
    {
        return DB::table('job_batches')->where('name', self::BATCH_NAME)
            ->whereNull('cancelled_at')->whereColumn('pending_jobs', '>', 'failed_jobs')->first();
    }

    /** @param iterable<Item> $items */
    public function primeItems(iterable $items): void
    {
        $paths = [];
        foreach ($items as $item) {
            foreach (($item->options ?? []) as $values) {
                foreach ($values as $value) {
                    if (is_string($value['thumbnail_path'] ?? null)) {
                        $paths[] = $value['thumbnail_path'];
                    }
                }
            }
            $variants = $item->relationLoaded('variants') ? $item->variants->all() : [];
            if ($item->relationLoaded('defaultVariant') && $item->defaultVariant) {
                $variants[] = $item->defaultVariant;
            }
            foreach ($variants as $variant) {
                if ($variant->relationLoaded('images')) {
                    foreach ($variant->images as $image) {
                        $paths[] = $image->image_path;
                    }
                }
            }
        }

        $this->primePaths($paths);
    }

    /** @param iterable<?string> $paths */
    public function primePaths(iterable $paths): void
    {
        $paths = array_values(array_unique(array_filter(is_array($paths) ? $paths : iterator_to_array($paths), 'is_string')));
        foreach (array_chunk($paths, 400) as $chunk) {
            foreach ($chunk as $path) {
                $this->variantsByPath[$path] = null;
            }
            foreach (ProductImageOptimization::query()->whereIn('source_path', $chunk)->get() as $record) {
                $this->variantsByPath[$record->source_path] = $record->variants;
            }
        }
    }

    /** @return array{thumbnail_url: ?string, display_url: ?string, zoom_url: ?string} */
    public function urls(?string $path): array
    {
        return [
            'thumbnail_url' => $this->urlFor($path, 'thumbnail'),
            'display_url' => $this->urlFor($path, 'display'),
            'zoom_url' => $this->urlFor($path, 'zoom'),
        ];
    }

    public function urlFor(?string $path, string $variant): ?string
    {
        if (! $path) {
            return null;
        }

        if (! array_key_exists($path, $this->variantsByPath)) {
            $this->variantsByPath[$path] = ProductImageOptimization::query()->where('source_path', $path)->first()?->variants;
        }

        $optimizedPath = $this->variantsByPath[$path][$variant]['path'] ?? null;

        return $optimizedPath
            ? url($optimizedPath)
            : url(Storage::disk('public')->url($path));
    }
}
