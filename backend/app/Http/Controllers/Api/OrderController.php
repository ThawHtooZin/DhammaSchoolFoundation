<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreOrderRequest;
use App\Http\Requests\Api\SubmitPaymentRequest;
use App\Http\Resources\OrderResource;
use App\Http\Resources\PaymentResource;
use App\Models\Order;
use App\Services\OrderCreationService;
use App\Services\OrderStatusService;
use App\Services\PaymentSubmissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->with(['orderItems.item.categoryRecord', 'payments.paymentMethod'])
            ->latest()
            ->paginate(15);

        return OrderResource::collection($orders);
    }

    public function store(StoreOrderRequest $request, OrderCreationService $orders): JsonResponse
    {
        $validated = $request->validated();
        $delivery = $request->safe()->only(['delivery_name', 'phone', 'address', 'township']);
        $order = $orders->create($request->user(), $validated['items'], $delivery);

        return (new OrderResource($order))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, Order $order): OrderResource
    {
        Gate::authorize('view', $order);

        return new OrderResource($order->load(['orderItems.item.categoryRecord', 'payments.paymentMethod']));
    }

    public function cancel(Request $request, Order $order, OrderStatusService $statuses): JsonResponse
    {
        Gate::authorize('cancel', $order);
        $statuses->cancelByUser($order, (int) $request->user()->id);

        return response()->json(['message' => 'Order cancelled.']);
    }

    public function submitPayment(
        SubmitPaymentRequest $request,
        Order $order,
        PaymentSubmissionService $payments,
    ): JsonResponse {
        Gate::authorize('view', $order);
        $validated = $request->validated();

        if ((int) $validated['amount'] !== (int) $order->total_amount) {
            throw ValidationException::withMessages([
                'amount' => 'The payment amount must match the order total.',
            ]);
        }

        $payment = $payments->submit(
            $order,
            $request->user(),
            (int) $validated['payment_method_id'],
            (int) $validated['amount'],
            $validated['slip'],
        );

        return response()->json(['data' => (new PaymentResource($payment))->resolve()], 201);
    }
}
