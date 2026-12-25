<?php

namespace App\Http\Controllers\Admin;

use App\Services\TrafficAnalytics;
use Illuminate\View\View;

class TrafficLogController
{
    public function __invoke(TrafficAnalytics $traffic): View
    {
        return view('admin.traffic-log', ['logs' => $traffic->logs()]);
    }
}
