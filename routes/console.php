<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Daily database-only backup
Schedule::command('backup:run --only-db')->twiceMonthly(1, 15, '02:00')->withoutOverlapping();
Schedule::command('backup:run')->monthly()->at('02:00');
Schedule::command('backup:clean --config=backup')->twiceMonthly(1, 15, '03:00')->withoutOverlapping();
// Daily Google Drive upload of backups
Schedule::call(function () {
    $controller = new \App\Http\Controllers\GoogleDriveController();
    $controller->upload();
})->twiceMonthly(1, 15, '02:30')->withoutOverlapping();