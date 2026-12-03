<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreCartItemRequest;
use App\Http\Requests\Api\UpdateCartItemRequest;
use App\Models\Cart;
use App\Http\Resources\CartResource;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function show(Request $request, CartService $carts): JsonResponse
    {
        return $this->responseFor($carts->getForUser($request->user()));
    }

    public function add(StoreCartItemRequest $request, CartService $carts): JsonResponse
    {
        $data = $request->validated();

        return $this->responseFor($carts->addItem(
            $request->user(),
            (int) $data['item_id'],
            (int) $data['quantity'],
        ));
    }

    public function update(
        UpdateCartItemRequest $request,
        int $item,
        CartService $carts,
    ): JsonResponse {
        return $this->responseFor($carts->updateQuantity(
            $request->user(),
            $item,
            (int) $request->validated('quantity'),
        ));
    }

    public function remove(Request $request, int $item, CartService $carts): JsonResponse
    {
        return $this->responseFor($carts->removeItem($request->user(), $item));
    }

    public function clear(Request $request, CartService $carts): JsonResponse
    {
        return $this->responseFor($carts->clear($request->user()));
    }

    private function responseFor(Cart $cart): JsonResponse
    {
        return (new CartResource($cart))->response()->setStatusCode(200);
    }
}
