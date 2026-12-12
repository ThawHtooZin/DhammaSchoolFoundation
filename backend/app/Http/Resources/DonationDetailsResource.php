<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DonationDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->bankDetails()['label'],
            'account_holder' => $this->account_name,
            'phone_number' => $this->phone_number,
            'available' => filled($this->account_name) && filled($this->phone_number),
        ];
    }
}
