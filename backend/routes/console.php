<?php

use App\Services\AccountDeletionFileCleanup;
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
