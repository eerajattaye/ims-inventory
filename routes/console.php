<?php

use App\Jobs\ApplyMonthlyDepreciation;
use App\Jobs\CheckDelayedTransfers;
use App\Jobs\CheckReorderPoints;
use App\Jobs\CheckWarranties;
use App\Jobs\MonitorSlaBreaches;
use App\Services\V1\InventoryTransferScheduledReminderService;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new ApplyMonthlyDepreciation)->monthlyOn(1, '00:00')->withoutOverlapping();
Schedule::job(new CheckWarranties)->daily()->withoutOverlapping();
Schedule::job(new MonitorSlaBreaches)->everyFifteenMinutes()->withoutOverlapping();
Schedule::job(new CheckReorderPoints)->daily()->withoutOverlapping();
Schedule::command('assets:check-maintenance')->daily()->withoutOverlapping();
Schedule::command('app:clear-expired-reservations')->hourly()->withoutOverlapping();

Schedule::call(function () {
    InventoryTransferScheduledReminderService::sendScheduledReminders();
})->name('inventory-transfer-reminders')->dailyAt('08:00')->withoutOverlapping();

Schedule::job(new CheckDelayedTransfers)->daily()->withoutOverlapping();
