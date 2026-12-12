<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentMethodResource;
use App\Models\PaymentMethod;

class DonationDetailsController extends Controller
{
    public function __invoke()
    {
        return PaymentMethodResource::collection(
            PaymentMethod::query()->where('is_active', true)->orderBy('provider_name')->get(),
        );
    }
}
