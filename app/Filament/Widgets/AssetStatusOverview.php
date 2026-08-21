<?php

namespace App\Filament\Widgets;

use App\Models\V1\Asset;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Widget;

class AssetStatusOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;
    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        return [
            Stat::make('Total Asset', Asset::count())
                ->description('All assets')
                ->icon('heroicon-o-computer-desktop')
                ->color('primary'),
            Stat::make('In Use', Asset::where('status', 'in_use')->count())
                ->description('Active deployment')
                ->icon('heroicon-o-check-circle')
                ->color('success'),
            Stat::make('Under Maintenance', Asset::where('status', 'under_maintenance')->count())
                ->description('Currently in maintenance')
                ->icon('heroicon-o-wrench')
                ->color('warning'),
            Stat::make('Retired', Asset::where('status', 'retired')->count())
                ->description('End of life')
                ->icon('heroicon-' . Heroicon::OutlinedNoSymbol->value)
                ->color('danger'),
        ];
    }
}
