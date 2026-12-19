<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::enum(OrderStatus::class)],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        if (($filters['status'] ?? null) !== null || ($filters['search'] ?? null) !== null) {
            abort_unless($request->user('management')->can('orders.filter'), 403);
        }

        $orders = Order::query()
            ->with(['user', 'payments.paymentMethod'])
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('order_number', 'like', "%{$search}%")
                        ->orWhere('delivery_name', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($query) use ($search): void {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'filters'));
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);
        $order->load(['user', 'orderItems.item.categoryRecord', 'payments.paymentMethod', 'payments.reviewer']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(
        UpdateOrderStatusRequest $request,
        Order $order,
        OrderStatusService $statuses,
    ): RedirectResponse {
        $statuses->transitionByManagement($order, OrderStatus::from($request->validated('status')));

        return redirect()->route('admin.orders.show', $order)->with('success', 'Order status updated.');
    }
}
