<?php

namespace App\Filament\Resources\Core\Assets\Widgets;

use App\Enums\Icons;
use App\Models\V1\Asset;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AssetStatsOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '60s';
    public function getColumns(): int | array
    {
        return [
            'md' => 4,
            'xl' => 5,
        ];
    }
    protected function getStats(): array
    {
        return [
            Stat::make('Total Assets', Asset::count())
                ->description('All assets')
                ->icon(Icons::ASSET)
                ->color('primary'),

            Stat::make('In Use', Asset::where('status', 'in_use')->count())
                ->description('Currently deployed & in use')
                ->icon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make('Under Maintenance', Asset::where('status', 'under_maintenance')->count())
                ->description('Undergoing service')
                ->icon('heroicon-o-wrench')
                ->color('warning'),

            Stat::make('Retired', Asset::where('status', 'retired')->count())
                ->description('End of life')
                ->icon(Icons::PROHIBIT)
                ->color('danger'),
        ];
    }
}
