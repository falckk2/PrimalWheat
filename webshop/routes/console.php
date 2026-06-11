<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Close ended auctions and notify winners. On the webbhotell this is driven
// by a cron entry running `php artisan schedule:run` every minute.
Schedule::command('marketplace:close-auctions')->everyMinute();
