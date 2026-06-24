<?php

namespace App\Traits;

use Carbon\Carbon;

trait HasMaintenanceSchedule
{
    public function updateNextMaintenanceDate(): void
    {
        $last = $this->last_maintenance_date ?? $this->deployment_date ?? $this->purchase_date;
        if ($last && $this->maintenance_interval_days) {
            $this->next_maintenance_date = Carbon::parse($last)->addDays($this->maintenance_interval_days);
            $this->saveQuietly();
        }
    }
}
