<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Scheduled maintenance
|--------------------------------------------------------------------------
|
| These tasks keep the operational tables bounded. They rely on the scheduler
| running (`php artisan schedule:run` every minute via cron or `schedule:work`).
|
*/

Schedule::command('activitylog:clean --days=365')
    ->daily()
    ->withoutOverlapping();

Schedule::command('queue:prune-failed --hours=48')
    ->daily()
    ->withoutOverlapping();

Schedule::command('queue:prune-batches --hours=48')
    ->daily()
    ->withoutOverlapping();

/*
|--------------------------------------------------------------------------
| Database backups
|--------------------------------------------------------------------------
|
| Only the database is dumped; uploaded files live on the configured
| filesystem disk. `backup:monitor` alerts when the newest backup is
| older than a day or the backup set grows past its storage budget.
|
*/

Schedule::command('backup:clean')
    ->dailyAt('01:00')
    ->withoutOverlapping();

Schedule::command('backup:run --only-db')
    ->dailyAt('01:30')
    ->withoutOverlapping();

Schedule::command('backup:monitor')
    ->dailyAt('02:00')
    ->withoutOverlapping();
