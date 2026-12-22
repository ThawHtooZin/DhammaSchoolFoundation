<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreSchoolRegisterRequest;
use App\Services\SchoolRegisterSubmissionService;
use Illuminate\Http\JsonResponse;

class SchoolRegisterController extends Controller
{
    public function store(StoreSchoolRegisterRequest $request, SchoolRegisterSubmissionService $submissions): JsonResponse
    {
        $validated = $request->validated();
        $signature = $validated['signature_image'];
        $result = $submissions->submit($validated, $signature, $request->user()->id);
        $submission = $result['submission'];

        return response()->json([
            'data' => [
                'id' => $submission->id,
                'submitted_at' => $submission->created_at->toISOString(),
            ],
            'message' => 'ကျောင်းစာရင်းကို သိမ်းဆည်းပြီးပါပြီ။',
        ], $result['reused'] ? 200 : 201);
    }
}
