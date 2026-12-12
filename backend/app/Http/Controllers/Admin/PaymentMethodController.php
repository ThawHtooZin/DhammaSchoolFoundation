<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePaymentMethodRequest;
use App\Http\Requests\Admin\UpdatePaymentMethodRequest;
use App\Http\Requests\Admin\UpdatePaymentMethodStatusRequest;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    public function index(): View
    {
        $paymentMethods = PaymentMethod::query()->orderBy('provider_name')->paginate(15);

        return view('admin.payment-methods.index', compact('paymentMethods'));
    }

    public function create(): View
    {
        return view('admin.payment-methods.create', ['paymentMethod' => null]);
    }

    public function store(StorePaymentMethodRequest $request): RedirectResponse
    {
        $attributes = $request->validated();
        $logo = $attributes['logo'];
        unset($attributes['logo']);

        $paymentMethod = PaymentMethod::query()->create([
            ...$attributes,
            'logo_path' => $logo->store('payment-method-logos', 'public'),
            'is_active' => true,
        ]);

        return redirect()->route('admin.payment-methods.show', $paymentMethod)
            ->with('success', 'Payment method created.');
    }

    public function show(PaymentMethod $paymentMethod): View
    {
        return view('admin.payment-methods.show', ['paymentMethod' => $paymentMethod]);
    }

    public function edit(PaymentMethod $paymentMethod): View
    {
        return view('admin.payment-methods.edit', ['paymentMethod' => $paymentMethod]);
    }

    public function update(UpdatePaymentMethodRequest $request, PaymentMethod $paymentMethod): RedirectResponse
    {
        $attributes = $request->validated();
        $logo = $attributes['logo'] ?? null;
        unset($attributes['logo']);
        $previousLogo = $paymentMethod->logo_path;

        if ($logo) {
            $attributes['logo_path'] = $logo->store('payment-method-logos', 'public');
        }

        $paymentMethod->update($attributes);

        if ($logo && $previousLogo) {
            Storage::disk('public')->delete($previousLogo);
        }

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

    public function destroy(PaymentMethod $paymentMethod): RedirectResponse
    {
        $paymentMethod->delete();

        return redirect()->route('admin.payment-methods.index')
            ->with('success', 'Payment method deleted. It remains attached to existing payment and donation history.');
    }
}
