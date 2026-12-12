<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentMethodResource;
use App\Models\PaymentMethod;

class PaymentMethodController extends Controller
{
    public function index()
    {
        return PaymentMethodResource::collection(
            PaymentMethod::query()->where('is_active', true)->orderBy('provider_name')->paginate(100)
        );
    }
}
