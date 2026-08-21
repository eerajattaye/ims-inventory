<?php

namespace App\Console\Commands;

use App\Models\V1\Asset;
use App\Services\V1\AlertService;
use Carbon\Carbon;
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
        $assets = Asset::whereNotNull('next_maintenance_date')
            ->where('next_maintenance_date', '<=', Carbon::today())
            ->where('is_active', true)
            ->get();

        $assets->each(static fn (Asset $asset) => AlertService::maintenanceDue($asset));

        $this->info("Created or refreshed {$assets->count()} maintenance alerts.");

        return self::SUCCESS;
    }
}
