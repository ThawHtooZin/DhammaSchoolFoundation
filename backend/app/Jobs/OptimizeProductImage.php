<?php

namespace App\Jobs;

use App\Models\ProductImageOptimization;
use App\Services\ProductImageOptimizationService;
use App\Services\ProductImageProcessor;
use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class OptimizeProductImage implements ShouldQueue
{
    use Batchable, Queueable;

    public int $tries = 3;

    public int $timeout = 60;

    public function __construct(public int $id) {}

    public function backoff(): array
    {
        return [5, 15];
    }

    public function handle(ProductImageOptimizationService $images, ProductImageProcessor $processor): void
    {
        if ($this->batch()?->cancelled()) {
            return;
        }

        $images->optimize($this->id, $processor);
    }

    public function failed(?Throwable $exception): void
    {
        ProductImageOptimization::query()->whereKey($this->id)->where('status', 'processing')
            ->where('updated_at', '<=', now()->subSeconds(60))
            ->update(['status' => 'failed', 'error' => 'Image processing timed out.']);
    }
}
