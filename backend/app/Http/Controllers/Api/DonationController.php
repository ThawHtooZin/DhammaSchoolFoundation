<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreDonationRequest;
use App\Models\User;
use App\Services\DonationSubmissionService;
use Illuminate\Http\JsonResponse;

class DonationController extends Controller
{
    public function store(StoreDonationRequest $request, DonationSubmissionService $submissions): JsonResponse
    {
        $user = $request->user('sanctum');
        abort_unless($user instanceof User, 401);
        $attributes = $request->safe()->only([
            'donor_name',
            'email',
            'phone',
            'amount',
            'payment_method_id',
            'message',
            'language',
            'idempotency_key',
        ]);
        $attributes['email'] = $user->email;
        $result = $submissions->submit($attributes, $request->file('payment_slip'), $user);
        $donation = $result['donation'];

        return response()->json([
            'data' => [
                'id' => $donation->id,
                'status' => $donation->status->value,
                'submitted_at' => $donation->created_at->toISOString(),
            ],
            'message' => __('donations.submitted'),
        ], $result['reused'] ? 200 : 201);
    }
}
