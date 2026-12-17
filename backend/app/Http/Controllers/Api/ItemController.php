<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ItemResource;
use App\Models\Item;
use App\Services\ProductImageOptimizationService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ItemController extends Controller
{
    public function index(Request $request, ProductImageOptimizationService $images)
    {
        $perPage = $request->query('per_page', 15);

        if (filter_var($perPage, FILTER_VALIDATE_INT) === false || (int) $perPage < 1 || (int) $perPage > 50) {
            throw ValidationException::withMessages(['per_page' => 'Per-page must be an integer between 1 and 50.']);
        }

        $items = Item::query()
            ->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('category_id')
                ->orWhereHas('categoryRecord', fn ($category) => $category->where('is_active', true)))
            ->whereHas('variants', fn ($query) => $query->where('is_active', true)->where('stock_quantity', '>', 0))
            ->with(['categoryRecord', 'defaultVariant.images', 'variants.item', 'variants.images'])
            ->orderBy('name')
            ->paginate((int) $perPage)
            ->withQueryString();

        $images->primeItems($items->getCollection());

        return ItemResource::collection($items);
    }

    public function show(Item $item, ProductImageOptimizationService $images): ItemResource
    {
        $item->load(['categoryRecord', 'defaultVariant.images', 'variants.item', 'variants.images']);
        abort_unless($item->is_active && ($item->categoryRecord?->is_active ?? true) && $item->variants->contains(fn ($variant) => $variant->is_active && $variant->stock_quantity > 0), 404);

        $images->primeItems([$item]);

        return new ItemResource($item);
    }
}
