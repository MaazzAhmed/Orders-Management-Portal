<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Schedule::command('queue:work --stop-when-empty')->everyMinute()->withoutOverlapping();

//  # Har minute queue process kare
// * * * * * /opt/alt/php83/usr/bin/php /home/username/yourdomain.com/artisan queue:work --stop-when-empty >> /dev/null 2>&1