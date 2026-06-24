<?php

namespace App\Console\Commands;

use App\Events\MaintenanceDue;
use App\Models\V1\Asset;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('assets:check-maintenance')]
#[Description('Check for assets due for maintenance and fire event')]
class CheckMaintenanceDue extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $assets = Asset::where('next_maintenance_date', '<=', Carbon::today())
            ->where('is_active', true)
            ->get();

//        Notification::make()
//            ->title('')
//        ;

        $this->info("Checked maintenance for " . $assets->count() . " assets.");
    }
}
