<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ItemResource;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 15);

        if (filter_var($perPage, FILTER_VALIDATE_INT) === false || (int) $perPage < 1 || (int) $perPage > 50) {
            throw ValidationException::withMessages(['per_page' => 'Per-page must be an integer between 1 and 50.']);
        }

        $items = Item::query()
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->paginate((int) $perPage)
            ->withQueryString();

        return ItemResource::collection($items);
    }

    public function show(Item $item): ItemResource
    {
        abort_unless($item->is_active && $item->availableStock() > 0, 404);

        return new ItemResource($item);
    }
}
