<?php

namespace App\Http\Resources;

use App\Support\PaymentMethodBankCatalog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PaymentMethodResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $bankDetails = PaymentMethodBankCatalog::get($this->provider_name);

        return [
            'id' => $this->id,
            'provider_name' => $this->provider_name,
            'name' => $this->provider_name,
            'logo_url' => $this->logo_path ? Storage::disk('public')->url($this->logo_path) : null,
            'logo_text' => $bankDetails['logo_text'],
            'logo_color' => $bankDetails['logo_color'],
            'account_name' => $this->account_name,
            'phone_number' => $this->phone_number,
            'available' => filled($this->account_name) && filled($this->phone_number),
        ];
    }
}
