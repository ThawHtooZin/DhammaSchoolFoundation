<?php

namespace App\Http\Controllers\Api;

use App\Services\TrafficAnalytics;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrafficViewController
{
    public function __invoke(Request $request, TrafficAnalytics $traffic): Response
    {
        $origin = $request->header('Origin');
        abort_unless(is_string($origin) && in_array($origin, config('cors.allowed_origins', []), true), 403);

        $traffic->record($request->ip() ?? '');

        return response()->noContent();
    }
}
