<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Daily database-only backup
Schedule::command('backup:run --only-db')->twiceMonthly(1, 15, '02:00')->name('backup-db-only')->withoutOverlapping();
Schedule::command('backup:run')->monthly()->at('02:00')->name('backup-run')->withoutOverlapping();
Schedule::command('backup:clean --config=backup')->twiceMonthly(1, 15, '03:00')->name('backup-clean')->withoutOverlapping();
// Daily Google Drive upload of backups
Schedule::call(function () {
    $controller = new \App\Http\Controllers\GoogleDriveController();
    $controller->upload();
})->twiceMonthly(1, 15, '02:30')->name('google-drive-upload')->withoutOverlapping();