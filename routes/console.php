<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new \App\Jobs\ApplyMonthlyDepreciation)->monthlyOn(1, '00:00');
Schedule::job(new \App\Jobs\CheckWarranties)->daily();
Schedule::job(new \App\Jobs\MonitorSlaBreaches)->everyFifteenMinutes();
Schedule::job(new \App\Jobs\CheckReorderPoints)->daily();
Schedule::command('assets:check-maintenance')->daily();
Schedule::command('app:clear-expired-reservations')->hourly();

Schedule::call(function () {
    \Log::info('Scheduler is running at ' . now());
})->everyMinute();

Schedule::call(function () {
    \App\Services\V1\InventoryTransferScheduledReminderService::sendScheduledReminders();
})->dailyAt('08:00');

Schedule::job(new \App\Jobs\CheckDelayedTransfers)->daily();
// Check and generate due maintenance work orders daily
Schedule::call(function () {
    \App\Services\V1\MaintenanceSchedulerService::generateDueWorkOrders();
})->dailyAt('06:00');

// Check failed backups daily
Schedule::call(function () {
    \App\Services\V1\BackupRecoveryService::checkFailedBackups();
})->dailyAt('08:00');

// Check scheduled recovery tests
Schedule::call(function () {
    \App\Services\V1\BackupRecoveryService::checkScheduledRecoveryTests();
})->dailyAt('07:00');
