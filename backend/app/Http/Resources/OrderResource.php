<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'order_number' => $this->order_number,
            'delivery_name' => $this->delivery_name,
            'phone' => $this->phone,
            'address' => $this->address,
            'township' => $this->township,
            'subtotal' => $this->subtotal,
            'total_amount' => $this->total_amount,
            'status' => $this->status->value,
            'rejection_reason' => $this->rejection_reason,
            'delivered_at' => $this->delivered_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'items' => OrderItemResource::collection($this->whenLoaded('orderItems')),
            'payments' => PaymentResource::collection($this->whenLoaded('payments')),
        ];
    }
}
