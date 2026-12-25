<?php

use App\Services\AccountDeletionFileCleanup;
use App\Services\TrafficAnalytics;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(fn () => app(AccountDeletionFileCleanup::class)->run())
    ->name('account-deletion-files')
    ->everyFiveMinutes()
    ->withoutOverlapping();

Schedule::call(fn () => app(TrafficAnalytics::class)->prune())
    ->name('traffic-views-prune')
    ->everyMinute()
    ->withoutOverlapping();
