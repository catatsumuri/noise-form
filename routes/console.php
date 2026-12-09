<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// 19:00 UTC is 04:00 in Japan.
Schedule::command('demo:reset')
    ->dailyAt('19:00')
    ->when(fn (): bool => config('demo.reset_enabled'));
