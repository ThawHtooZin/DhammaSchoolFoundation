<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'item_id' => $this->item_id,
            'variant_id' => $this->variant_id,
            'option_values' => $this->option_values ?: (object) [],
            'item_name' => $this->item_name,
            'category' => $this->whenLoaded('item', fn (): ?string => $this->item?->category),
            'category_name_mm' => $this->whenLoaded('item', fn (): ?string => $this->item?->category_name_mm),
            'unit_price' => $this->unit_price,
            'quantity' => $this->quantity,
            'subtotal' => $this->subtotal,
        ];
    }
}
