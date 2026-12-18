<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreItemRequest;
use App\Http\Requests\Admin\UpdateItemRequest;
use App\Http\Requests\Admin\UpdateItemStatusRequest;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Item;
use App\Models\ProductImageOptimization;
use App\Services\ItemVariantCatalogService;
use App\Services\ProductImageOptimizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request, ProductImageOptimizationService $images): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);
        $items = Item::query()
            ->with(['categoryRecord', 'defaultVariant.images', 'variants'])
            ->when($filters['search'] ?? null, fn ($query, string $search) => $query->where('name', 'like', "%{$search}%"))
            ->when($filters['category_id'] ?? null, fn ($query, int $categoryId) => $query->where('category_id', $categoryId))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $categories = Category::query()->orderBy('sort_order')->orderBy('name')->get();
        $images->primeItems($items->getCollection());
        $failedImages = ProductImageOptimization::query()->where('status', 'failed')
            ->orderByDesc('updated_at')->limit(5)->get();
        $failedImageCount = ProductImageOptimization::query()->where('status', 'failed')->count();

        return view('admin.items.index', compact('items', 'filters', 'categories', 'failedImages', 'failedImageCount'));
    }

    public function create(): View
    {
        return view('admin.items.create', ['categories' => Category::query()->orderBy('sort_order')->orderBy('name')->get()]);
    }

    public function store(StoreItemRequest $request, ItemVariantCatalogService $catalog): RedirectResponse
    {
        $data = $request->validated();
        $item = DB::transaction(function () use ($data, $catalog): Item {
            $item = Item::query()->create([
                'name' => $data['name'],
                'category_id' => $data['category_id'],
                'options' => [],
                'is_active' => true,
            ]);
            $catalog->sync($item, $data['option_groups'] ?? [], $data['variants']);

            return $item;
        });

        return redirect()->route('admin.items.show', $item)->with('success', 'Item created.');
    }

    public function show(Item $item): View
    {
        $item->load(['categoryRecord', 'variants.images']);

        return view('admin.items.show', compact('item'));
    }

    public function edit(Item $item, ProductImageOptimizationService $images): View
    {
        $item->load(['categoryRecord', 'variants.images']);
        $images->primeItems([$item]);

        $categories = Category::query()->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.items.edit', compact('item', 'categories', 'images'));
    }

    public function update(UpdateItemRequest $request, Item $item, ItemVariantCatalogService $catalog): RedirectResponse
    {
        $data = $request->validated();
        DB::transaction(function () use ($item, $data, $catalog): void {
            $item->update(['name' => $data['name'], 'category_id' => $data['category_id'] ?? null]);
            $catalog->sync($item, $data['option_groups'] ?? [], $data['variants']);
        });

        return redirect()->route('admin.items.show', $item)->with('success', 'Item updated.');
    }

    public function updateStatus(UpdateItemStatusRequest $request, Item $item): RedirectResponse
    {
        $item->update(['is_active' => $request->boolean('is_active')]);

        return redirect()->route('admin.items.show', $item)->with('success', 'Item availability updated.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        DB::transaction(function () use ($item): void {
            $variantIds = $item->variants()->orderBy('id')->lockForUpdate()->pluck('id');
            $item->variants()->whereKey($variantIds)->update(['is_active' => false]);
            $item->delete();
            CartItem::query()->whereIn('variant_id', $variantIds)->delete();
        }, attempts: 3);

        return redirect()->route('admin.items.index')->with('success', 'Item deleted.');
    }
}
