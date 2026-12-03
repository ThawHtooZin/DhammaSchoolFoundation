<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreItemRequest;
use App\Http\Requests\Admin\UpdateItemRequest;
use App\Http\Requests\Admin\UpdateItemStatusRequest;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $items = Item::query()
            ->when($filters['search'] ?? null, fn ($query, string $search) => $query->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.items.index', compact('items', 'filters'));
    }

    public function create(): View
    {
        return view('admin.items.create');
    }

    public function store(StoreItemRequest $request): RedirectResponse
    {
        $attributes = $request->safe()->except('image');
        $attributes['is_active'] = true;

        if ($request->hasFile('image')) {
            $attributes['image'] = $this->storeImage($request);
        }

        $item = Item::query()->create($attributes);

        return redirect()->route('admin.items.show', $item)->with('success', 'Item created.');
    }

    public function show(Item $item): View
    {
        return view('admin.items.show', compact('item'));
    }

    public function edit(Item $item): View
    {
        return view('admin.items.edit', compact('item'));
    }

    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $attributes = $request->safe()->except('image');
        $oldImage = $item->image;

        if ($request->hasFile('image')) {
            $attributes['image'] = $this->storeImage($request);
        }

        $item->update($attributes);

        if ($oldImage && isset($attributes['image']) && ! Storage::disk('public')->delete($oldImage)) {
            throw new RuntimeException('The replaced item image could not be removed.');
        }

        return redirect()->route('admin.items.show', $item)->with('success', 'Item updated.');
    }

    public function updateStatus(UpdateItemStatusRequest $request, Item $item): RedirectResponse
    {
        $item->update(['is_active' => $request->boolean('is_active')]);

        return redirect()->route('admin.items.show', $item)->with('success', 'Item availability updated.');
    }

    private function storeImage(StoreItemRequest|UpdateItemRequest $request): string
    {
        $path = $request->file('image')->store('items', 'public');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('The item image could not be stored.');
        }

        return $path;
    }
}
