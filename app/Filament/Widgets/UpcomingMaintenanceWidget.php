<?php

namespace App\Filament\Widgets;

use App\Models\V1\Asset;
use Carbon\Carbon;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class UpcomingMaintenanceWidget extends TableWidget
{
    protected static ?int $sort = 4;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Asset::query()->whereNotNull('next_maintenance_date')
                ->where('next_maintenance_date', '<=', Carbon::today()->addDays(7))
                ->where('is_active', true)
                ->latest('next_maintenance_date'))
            ->columns([
                TextColumn::make('asset_tag')
                    ->label('Asset Tag')
                    ->searchable(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('next_maintenance_date')
                    ->label('Due Date')
                    ->date()
                    ->sortable(),
                TextColumn::make('days_until_maintenance')
                    ->label('Days Left')
                    ->state(fn (Asset $record): int => Carbon::today()->diffInDays($record->next_maintenance_date, false))
                    ->numeric()
                    ->color(fn ($state) => $state <= 0 ? 'danger' : ($state <= 3 ? 'warning' : 'success')),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ])->heading('Upcoming Maintenance (Next 7 days)');
    }
}
