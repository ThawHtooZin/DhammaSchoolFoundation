<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CheckoutRequest;
use App\Http\Resources\OrderResource;
use App\Services\CheckoutService;
use Illuminate\Http\JsonResponse;

class CheckoutController extends Controller
{
    public function store(CheckoutRequest $request, CheckoutService $checkout): JsonResponse
    {
        $delivery = $request->safe()->only(['delivery_name', 'phone', 'address', 'township']);
        $order = $checkout->checkout($request->user(), $delivery);

        return (new OrderResource($order))
            ->response()
            ->setStatusCode(201);
    }
}
