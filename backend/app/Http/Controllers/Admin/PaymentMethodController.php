<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePaymentMethodRequest;
use App\Http\Requests\Admin\UpdatePaymentMethodRequest;
use App\Http\Requests\Admin\UpdatePaymentMethodStatusRequest;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    public function index(): View
    {
        $paymentMethods = PaymentMethod::query()->orderBy('name')->paginate(15);

        return view('admin.payment-methods.index', compact('paymentMethods'));
    }

    public function create(): View
    {
        return view('admin.payment-methods.create');
    }

    public function store(StorePaymentMethodRequest $request): RedirectResponse
    {
        $paymentMethod = PaymentMethod::query()->create([
            ...$request->validated(),
            'is_active' => true,
        ]);

        return redirect()->route('admin.payment-methods.show', $paymentMethod)
            ->with('success', 'Payment method created.');
    }

    public function show(PaymentMethod $paymentMethod): View
    {
        return view('admin.payment-methods.show', compact('paymentMethod'));
    }

    public function edit(PaymentMethod $paymentMethod): View
    {
        return view('admin.payment-methods.edit', compact('paymentMethod'));
    }

    public function update(UpdatePaymentMethodRequest $request, PaymentMethod $paymentMethod): RedirectResponse
    {
        $paymentMethod->update($request->validated());

        return redirect()->route('admin.payment-methods.show', $paymentMethod)
            ->with('success', 'Payment method updated.');
    }

    public function updateStatus(
        UpdatePaymentMethodStatusRequest $request,
        PaymentMethod $paymentMethod,
    ): RedirectResponse {
        $paymentMethod->update(['is_active' => $request->boolean('is_active')]);

        return redirect()->route('admin.payment-methods.show', $paymentMethod)
            ->with('success', 'Payment method availability updated.');
    }
}
