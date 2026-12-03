<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentSlipService;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentSlipController extends Controller
{
    public function show(Order $order, Payment $payment, PaymentSlipService $slips): StreamedResponse
    {
        abort_unless((int) $payment->order_id === (int) $order->id, 404);
        Gate::authorize('view', $order);
        Gate::authorize('viewSlip', $payment);

        return $slips->response($payment);
    }
}
