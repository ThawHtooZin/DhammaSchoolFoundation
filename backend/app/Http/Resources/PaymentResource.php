<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'amount' => $this->amount,
            'status' => $this->status->value,
            'rejection_reason' => $this->rejection_reason,
            'reviewed_at' => $this->reviewed_at?->toISOString(),
            'payment_method' => new PaymentMethodResource($this->whenLoaded('paymentMethod')),
            'slip_url' => route('api.orders.payments.slip', [
                'order' => $this->order_id,
                'payment' => $this->id,
            ]),
        ];
    }
}
