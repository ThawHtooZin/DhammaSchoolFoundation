<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectPaymentRequest;
use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentReviewService;
use Illuminate\Http\RedirectResponse;

class PaymentReviewController extends Controller
{
    public function approve(Order $order, Payment $payment, PaymentReviewService $reviews): RedirectResponse
    {
        abort_unless((int) $payment->order_id === (int) $order->id, 404);
        $reviews->approve($order, $payment, request()->user('management'));

        return redirect()->route('admin.orders.show', $order)->with('success', 'Payment approved.');
    }

    public function reject(
        RejectPaymentRequest $request,
        Order $order,
        Payment $payment,
        PaymentReviewService $reviews,
    ): RedirectResponse {
        abort_unless((int) $payment->order_id === (int) $order->id, 404);
        $reviews->reject($order, $payment, $request->user('management'), $request->validated('rejection_reason'));

        return redirect()->route('admin.orders.show', $order)->with('success', 'Payment rejected.');
    }
}
