<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class PaymentSubmissionService
{
    public function __construct(private readonly PaymentSlipService $slips) {}

    public function submit(
        Order $order,
        User $user,
        int $paymentMethodId,
        int $amount,
        UploadedFile $slip,
    ): Payment {
        $path = $this->slips->store($slip);

        try {
            return DB::transaction(function () use ($order, $user, $paymentMethodId, $amount, $path): Payment {
                $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);

                if ((int) $lockedOrder->user_id !== (int) $user->id) {
                    throw ValidationException::withMessages(['order' => 'This order is not available.']);
                }

                if ($amount !== (int) $lockedOrder->total_amount) {
                    throw ValidationException::withMessages(['amount' => 'The payment amount must match the order total.']);
                }

                $paymentMethod = PaymentMethod::query()
                    ->whereKey($paymentMethodId)
                    ->where('is_active', true)
                    ->first();

                if (! $paymentMethod) {
                    throw ValidationException::withMessages(['payment_method_id' => 'Select an active payment method.']);
                }

                $hasPendingAttempt = $lockedOrder->payments()
                    ->where('status', PaymentStatus::Pending->value)
                    ->exists();

                if ($hasPendingAttempt) {
                    throw ValidationException::withMessages(['order' => 'A payment is already awaiting review.']);
                }

                if (! in_array($lockedOrder->status, [OrderStatus::PendingPayment, OrderStatus::PaymentRejected], true)) {
                    throw ValidationException::withMessages(['order' => 'This order cannot accept a payment right now.']);
                }

                if ($lockedOrder->status === OrderStatus::PaymentRejected) {
                    $lastAttempt = $lockedOrder->payments()->latest('id')->first();

                    if (! $lastAttempt || $lastAttempt->status !== PaymentStatus::Rejected) {
                        throw ValidationException::withMessages(['order' => 'The previous payment attempt is not eligible for replacement.']);
                    }
                }

                $payment = new Payment([
                    'order_id' => $lockedOrder->id,
                    'payment_method_id' => $paymentMethod->id,
                    'amount' => $amount,
                    'slip_image' => $path,
                ]);
                $payment->status = PaymentStatus::Pending;
                $payment->save();

                app(OrderStatusService::class)->transition($lockedOrder, OrderStatus::PaymentSubmitted);

                return $payment->load('paymentMethod');
            });
        } catch (Throwable $exception) {
            try {
                $this->slips->deleteStored($path);
            } catch (Throwable $cleanupException) {
                report($cleanupException);
            }

            throw $exception;
        }
    }
}
