<?php

namespace App\Services\V1;

use App\Models\V1\Asset;
use App\Models\V1\DepreciationSchedule;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class DepreciationService
{
    public static function generate(Asset $asset): DepreciationSchedule
    {
        return DB::transaction(static function () use ($asset): DepreciationSchedule {
            $cost = max(0, (float) ($asset->purchase_cost ?? 0));
            $salvage = min($cost, max(0, (float) ($asset->salvage_value ?? 0)));
            $months = max(1, (int) ($asset->useful_life_months ?? 60));
            $method = $asset->depreciation_method ?? 'straight_line';
            $start = ($asset->deployment_date ?? $asset->purchase_date ?? today())->copy()->startOfDay();

            $schedule = DepreciationSchedule::updateOrCreate(
                ['asset_id' => $asset->id],
                [
                    'method' => $method,
                    'purchase_cost' => $cost,
                    'salvage_value' => $salvage,
                    'useful_life_months' => $months,
                    'monthly_depreciation' => self::depreciationForPeriod($method, $cost, $salvage, $months, 1),
                    'start_date' => $start,
                    'end_date' => $start->copy()->addMonthsNoOverflow($months),
                    'current_book_value' => $cost,
                    'is_active' => true,
                ],
            );

            return self::recalculate($asset, today(), $schedule);
        });
    }

    /**
     * Recalculate the asset as of a date. This is deterministic, so retries in the
     * same accounting period cannot post depreciation more than once.
     */
    public static function applyMonthly(Asset $asset, ?CarbonInterface $asOf = null): void
    {
        DB::transaction(static function () use ($asset, $asOf): void {
            $schedule = $asset->depreciationSchedule()->lockForUpdate()->first();

            if (! $schedule || ! $schedule->is_active) {
                return;
            }

            self::recalculate($asset, $asOf ?? today(), $schedule);
        });
    }

    private static function recalculate(
        Asset $asset,
        CarbonInterface $asOf,
        DepreciationSchedule $schedule,
    ): DepreciationSchedule {
        $cost = (float) $schedule->purchase_cost;
        $salvage = (float) $schedule->salvage_value;
        $months = (int) $schedule->useful_life_months;
        $start = Carbon::parse($schedule->start_date)->startOfDay();
        $date = Carbon::parse($asOf)->startOfDay();
        $elapsedMonths = $date->lt($start)
            ? 0
            : min($months, (int) floor($start->floatDiffInMonths($date)));

        $accumulated = 0.0;
        for ($period = 1; $period <= $elapsedMonths; $period++) {
            $accumulated += self::depreciationForPeriod(
                $schedule->method,
                $cost,
                $salvage,
                $months,
                $period,
                $accumulated,
            );
        }

        $maximum = max(0, $cost - $salvage);
        $accumulated = min($maximum, round($accumulated, 2));
        $bookValue = max($salvage, round($cost - $accumulated, 2));

        $schedule->forceFill([
            'accumulated_depreciation' => $accumulated,
            'current_book_value' => $bookValue,
            'last_depreciated_at' => $date,
            'is_active' => $elapsedMonths < $months && $bookValue > $salvage,
        ])->save();

        $asset->forceFill([
            'monthly_depreciation' => $schedule->monthly_depreciation,
            'accumulated_depreciation' => $accumulated,
            'current_value' => $bookValue,
        ])->saveQuietly();

        return $schedule->refresh();
    }

    private static function depreciationForPeriod(
        string $method,
        float $cost,
        float $salvage,
        int $months,
        int $period,
        float $alreadyAccumulated = 0,
    ): float {
        $depreciable = max(0, $cost - $salvage);

        if ($depreciable === 0.0 || $period > $months) {
            return 0.0;
        }

        return match ($method) {
            'declining_balance', 'double_declining' => min(
                max(0, ($cost - $alreadyAccumulated) * (2 / $months)),
                max(0, $depreciable - $alreadyAccumulated),
            ),
            'sum_of_years_digits' => $depreciable * (($months - $period + 1) / (($months * ($months + 1)) / 2)),
            default => $depreciable / $months,
        };
    }
}
