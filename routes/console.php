
<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('app:detect-missed-checkins')
    ->everyTenSeconds()
    ->withoutOverlapping(10)
    ->runInBackground();

Schedule::command('sos:escalate')->everyMinute();

Schedule::command('saferoute:send-weekly-digest')->weekly();
