<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreCartItemRequest;
use App\Http\Requests\Api\UpdateCartItemRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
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
            (int) ($data['item_id'] ?? 0),
            (int) $data['quantity'],
            isset($data['variant_id']) ? (int) $data['variant_id'] : null,
        ));
    }

    public function update(
        UpdateCartItemRequest $request,
        int $item,
        CartService $carts,
    ): JsonResponse {
        $variantId = $request->validated('variant_id');
        $cart = $variantId
            ? $carts->updateVariantLine($request->user(), $item, (int) $variantId, (int) $request->validated('quantity'))
            : $carts->updateLegacyItemQuantity($request->user(), $item, (int) $request->validated('quantity'));

        return $this->responseFor($cart);
    }

    public function remove(Request $request, int $item, CartService $carts): JsonResponse
    {
        $variantId = $request->query('variant_id');
        $cart = $variantId
            ? $carts->removeVariantLine($request->user(), $item, (int) $variantId)
            : $carts->removeLegacyItem($request->user(), $item);

        return $this->responseFor($cart);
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
