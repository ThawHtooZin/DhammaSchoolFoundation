<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\ManagementAccount;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentReviewService
{
    public function __construct(
        private readonly OrderStatusService $statuses,
    ) {}

    public function approve(Order $order, Payment $payment, ManagementAccount $reviewer): Payment
    {
        return $this->review($order, $payment, $reviewer, PaymentStatus::Approved);
    }

    public function reject(
        Order $order,
        Payment $payment,
        ManagementAccount $reviewer,
        string $reason,
    ): Payment {
        return $this->review($order, $payment, $reviewer, PaymentStatus::Rejected, $reason);
    }

    private function review(
        Order $order,
        Payment $payment,
        ManagementAccount $reviewer,
        PaymentStatus $decision,
        ?string $reason = null,
    ): Payment {
        return DB::transaction(function () use ($order, $payment, $reviewer, $decision, $reason): Payment {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $lockedPayment = Payment::query()
                ->where('order_id', $lockedOrder->id)
                ->lockForUpdate()
                ->findOrFail($payment->id);

            if ($lockedPayment->status !== PaymentStatus::Pending
                || $lockedOrder->status !== OrderStatus::PaymentSubmitted) {
                throw ValidationException::withMessages([
                    'payment' => 'Only the current pending payment for a submitted order can be reviewed.',
                ]);
            }

            if ((int) $lockedPayment->amount !== (int) $lockedOrder->total_amount) {
                throw ValidationException::withMessages([
                    'payment' => 'The payment amount does not match the order total.',
                ]);
            }

            if ($decision === PaymentStatus::Rejected && ($reason === null || trim($reason) === '')) {
                throw ValidationException::withMessages([
                    'rejection_reason' => 'A rejection reason is required.',
                ]);
            }

            $lockedPayment->forceFill([
                'status' => $decision,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
                'rejection_reason' => $decision === PaymentStatus::Rejected ? $reason : null,
            ])->save();

            $nextOrderStatus = $decision === PaymentStatus::Approved
                ? OrderStatus::PaymentApproved
                : OrderStatus::PaymentRejected;
            $lockedOrder->rejection_reason = $decision === PaymentStatus::Rejected ? $reason : null;
            $lockedOrder->save();
            $this->statuses->transition($lockedOrder, $nextOrderStatus);

            return $lockedPayment->load(['paymentMethod', 'reviewer']);
        });
    }
}
