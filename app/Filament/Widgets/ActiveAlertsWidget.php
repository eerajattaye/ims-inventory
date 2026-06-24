<?php

namespace App\Filament\Widgets;

use App\Enums\V2\AlertStatus;
use App\Models\V1\Alert;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class ActiveAlertsWidget extends TableWidget
{
    protected static ?int $sort = 2;
    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Alert::query()
                ->where('status', AlertStatus::ACTIVE->value)
                ->latest('triggered_at')
                ->limit(5))
            ->columns([
                TextColumn::make('triggered_at')->label('Time')->dateTime(),
                TextColumn::make('title')->searchable()->limit(50),
                TextColumn::make('severity')->badge(),
                TextColumn::make('asset.name')->label('Asset'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                Action::make('acknowledge')
                    ->label('Acknowledge')
                    ->icon('heroicon-o-check')
                    ->action(function (Alert $record): void {
                        $record->acknowledge(auth()->user());
                    })
                    ->requiresConfirmation(),
            ])
            ->heading('Active Alerts (Last 5)')
            ->defaultSort('triggered_at', 'desc');
    }
}
