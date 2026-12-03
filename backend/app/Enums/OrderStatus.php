<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PendingPayment = 'pending_payment';
    case PaymentSubmitted = 'payment_submitted';
    case PaymentApproved = 'payment_approved';
    case Processing = 'processing';
    case Delivered = 'delivered';
    case PaymentRejected = 'payment_rejected';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PendingPayment => 'Pending payment',
            self::PaymentSubmitted => 'Payment submitted',
            self::PaymentApproved => 'Payment approved',
            self::Processing => 'Processing',
            self::Delivered => 'Delivered',
            self::PaymentRejected => 'Payment rejected',
            self::Cancelled => 'Cancelled',
        };
    }
}
