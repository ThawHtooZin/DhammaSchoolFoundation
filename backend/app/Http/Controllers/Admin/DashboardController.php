<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CountryLookup;
use App\Services\GoogleAnalyticsService;
use App\Services\TrafficAnalytics;
use Illuminate\Database\QueryException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class DashboardController extends Controller
{
    public function __invoke(Request $request, GoogleAnalyticsService $analytics, TrafficAnalytics $traffic): View
    {
        $days = $request->integer('days', 30);
        $days = in_array($days, [7, 30, 90], true) ? $days : 30;
        $report = null;
        $liveUsers = null;
        $analyticsStatus = 'hidden';
        $trafficDays = $request->integer('traffic_days', 30);
        $trafficDays = in_array($trafficDays, [7, 30], true) ? $trafficDays : 30;
        $trafficSummary = null;
        $trafficUnavailable = false;
        $countryIndexReady = app(CountryLookup::class)->isAvailable();

        if ($request->user('management')->can('analytics.view')) {
            try {
                $trafficSummary = $traffic->summary($trafficDays);
            } catch (QueryException) {
                $trafficUnavailable = true;
            }

            $analyticsStatus = 'unconfigured';

            if ($analytics->isConfigured()) {
                try {
                    $report = $analytics->report($days);
                    $analyticsStatus = 'ready';
                } catch (ConnectionException|RequestException|RuntimeException) {
                    $analyticsStatus = 'unavailable';
                }

                if ($report !== null) {
                    try {
                        $liveUsers = $analytics->realtime();
                    } catch (ConnectionException|RequestException|RuntimeException) {
                        // Historical reports remain usable if realtime data is unavailable.
                    }
                }
            }
        }

        return view('admin.dashboard', compact('days', 'report', 'liveUsers', 'analyticsStatus', 'trafficDays', 'trafficSummary', 'trafficUnavailable', 'countryIndexReady'));
    }
}
