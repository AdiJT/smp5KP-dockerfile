<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pengingat H-3 pengembalian lewat email; server perlu cron "php artisan schedule:run" tiap menit.
Schedule::command('reservasi:ingatkan')->dailyAt('07:00');
