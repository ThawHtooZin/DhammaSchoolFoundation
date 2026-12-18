<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\ItemImage;
use App\Models\ProductImageOptimization;
use App\Services\ProductImageOptimizationService;
use App\Services\ProductImageProcessor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class ProductImageOptimizationController extends Controller
{
    public function scan(Request $request, ProductImageOptimizationService $images): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['variants', 'options'])],
            'after' => ['required', 'integer', 'min:0'],
        ]);

        if (! function_exists('imagewebp') || ! (gd_info()['WebP Support'] ?? false)) {
            return response()->json(['message' => 'PHP GD with WebP support is required.'], 503);
        }

        $rows = $data['type'] === 'variants'
            ? ItemImage::query()->whereHas('variant.item')->where('id', '>', $data['after'])
                ->orderBy('id')->limit(100)->get(['id', 'image_path'])
            : Item::query()->where('id', '>', $data['after'])
                ->orderBy('id')->limit(100)->get(['id', 'options']);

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

        $ids = [];
        foreach (array_unique(array_filter($paths, 'is_string')) as $path) {
            if ($path === '') {
                continue;
            }
            $record = $images->record($path);
            if ($record->status !== 'ready' || $record->recipe_version !== ProductImageProcessor::RECIPE_VERSION) {
                $ids[] = $record->id;
            }
        }

        return response()->json([
            'ids' => $ids,
            'next' => $rows->count() === 100 ? $rows->last()->id : null,
        ]);
    }

    public function pending(): JsonResponse
    {
        $query = ProductImageOptimization::query()->whereIn('status', ['pending', 'processing']);

        return response()->json([
            'total' => $query->count(),
            'ids' => $query->orderBy('id')->limit(100)->pluck('id'),
        ]);
    }

    public function process(
        ProductImageOptimization $optimization,
        ProductImageOptimizationService $images,
        ProductImageProcessor $processor,
    ): JsonResponse {
        try {
            $images->optimize($optimization->id, $processor);
        } catch (Throwable $exception) {
            report($exception);
        }

        $record = $optimization->fresh();

        return response()->json([
            'status' => $record->status,
            'error' => $record->error,
        ]);
    }
}
