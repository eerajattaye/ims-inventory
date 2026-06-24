<?php

namespace App\Services\V1;

use App\Models\V1\Asset;
use App\Models\V1\DepreciationSchedule;
use Carbon\Carbon;

class DepreciationService
{
    public static function generate(Asset $asset): DepreciationSchedule
    {
        $cost = max(0, $asset->purchase_cost ?? 0);
        $salvage = min($cost, $asset->salvage_value ?? 0);
        $months = max(1, $asset->useful_life_months ?? 60);
        $method = $asset->depreciation_method ?? 'straight_line';
        $years = $months / 12;

        // No depreciation if cost <= salvage
        if ($cost <= $salvage) {
            $monthly = 0;
        } else {
            $monthly = match ($method) {
                'declining_balance' => ($years > 0)
                ? ($cost * (1 - (($salvage / $cost) ** (1 / $years)))) / 12
                : ($cost - $salvage) / $months,
                default => ($cost - $salvage) / $months,
            };
            $monthly = max($monthly, 0); // ensure non‑negative
        }

        $start = $asset->deployment_date ?? $asset->purchase_date ?? Carbon::now();
        $end = (clone $start)->addMonths($months);

        return DepreciationSchedule::updateOrCreate(
            ['asset_id' => $asset->id],
            [
                'method' => $method,
                'purchase_cost' => $cost,
                'salvage_value' => $salvage,
                'useful_life_months' => $months,
                'monthly_depreciation' => $monthly,
                'start_date' => $start,
                'end_date' => $end,
                'current_book_value' => $cost,
                'is_active' => true,
            ]
        );
    }

    public static function applyMonthly(Asset $asset): void
    {
        $schedule = $asset->depreciationSchedule;
        if (!$schedule || $schedule->accumulated_depreciation >= ($schedule->purchase_cost - $schedule->salvage_value)) {
            return;
        }

        // Calculate new values
        $newAccumulated = $schedule->accumulated_depreciation + $schedule->monthly_depreciation;
        $maxAccumulated = $schedule->purchase_cost - $schedule->salvage_value;

        if ($newAccumulated > $maxAccumulated) {
            $newAccumulated = $maxAccumulated;
        }

        $newBookValue = $schedule->purchase_cost - $newAccumulated;
        $newBookValue = max($newBookValue, $schedule->salvage_value);

        // Update depreciation_schedules table
        $schedule->accumulated_depreciation = $newAccumulated;
        $schedule->current_book_value = $newBookValue;
        $schedule->save();

        // Update assets table
        $asset->accumulated_depreciation = $newAccumulated;
        $asset->current_value = $newBookValue;
        $asset->saveQuietly();
    }
}
