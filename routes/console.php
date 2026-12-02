<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Services\BookingService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Release expired DP holds independently of page visits.
Schedule::call(fn () => app(BookingService::class)->releaseExpiredHolds())
    ->everyMinute()
    ->name('release-expired-booking-holds')
    ->withoutOverlapping();
