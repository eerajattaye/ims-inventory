<?php

namespace App\Filament\Resources\Core\AssetLifecycleEvents\Tables;

use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Actions\ViewAction;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use ToneGabes\Filament\Icons\Enums\Phosphor;
use App\Filament\Resources\Core\Assets\AssetResource;

class AssetLifecycleEventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('event_at')
                    ->label('Date & Time')
                    ->dateTime(config('ims.dateTimeFormat'))
                    ->sortable(),
                TextColumn::make('asset.name')
                    ->url(fn($record) => AssetResource::getUrl('view', ['record' => $record->asset]))
                    ->icon(Phosphor::LinkDuotone)
                    ->label('Asset')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('event_type')
                    ->badge(),
                TextColumn::make('from_status')
                    ->placeholder('-')
                    ->label('From Status')
                    ->badge()
                    ->toggleable(),
                TextColumn::make('to_status')
                    ->placeholder('-')
                    ->label('To Status')
                    ->badge()
                    ->toggleable(),
                TextColumn::make('from_phase')
                    ->placeholder('-')
                    ->badge()
                    ->label('From Phase')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('to_phase')
                    ->placeholder('-')
                    ->badge()
                    ->label('To Phase')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('performed_by_name')
                    ->label('Performed By')
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('event_type')
                    ->label('Event Type')
                    ->options([
                        'status_change' => 'Status Change',
                        'phase_change' => 'Phase Change',
                        'deployment' => 'Deployment',
                        'decommission' => 'Decommission',
                        'assignment' => 'Assignment',
                        'return' => 'Return',
                    ]),
                SelectFilter::make('asset_id')
                    ->label('Asset')
                    ->relationship('asset', 'name'),
                Filter::make('event_at')
                    ->schema([
                        DatePicker::make('from_date'),
                        DatePicker::make('to_date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from_date'], fn($q, $date) => $q->whereDate('event_at', '>=', $date))
                            ->when($data['to_date'], fn($q, $date) => $q->whereDate('event_at', '<=', $date));
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
