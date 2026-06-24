<?php

namespace App\Filament\Resources\Core\AssetAssignments\Tables;

use App\Enums\Icons;
use App\Models\User;
use Filament\Tables\Table;
use App\Models\V1\Location;
use App\Models\V1\WorkOrder;
use App\Models\V1\Department;
use Filament\Actions\Action;
use App\Enums\V1\AssignmentType;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use App\Models\V1\AssetAssignment;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Log;
use App\Services\V1\AssignmentService;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\TernaryFilter;
use App\Filament\Resources\Core\Assets\AssetResource;

class AssetAssignmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('asset.name')
                    ->label('Asset')
                    ->searchable()
                    ->sortable()
                    ->url(fn($record) => AssetResource::getUrl('view', ['record' => $record->asset]))
                    ->openUrlInNewTab(),
                TextColumn::make('assignment_type')->badge()
                    ->label('Type'),
                TextColumn::make('assignable_name')
                    ->label('Assigned To')
                    ->state(function ($record) {
                        return match ($record->assignable_type) {
                            User::class, Department::class, Location::class => $record->assignable?->name,
                            WorkOrder::class => $record->assignable?->work_order_number,
                            default => 'N/A',
                        };
                    })
//                    ->badge()
                    ->color('gray'),
                TextColumn::make('assigned_at')
                    ->dateTime(config('ims.dateTimeFormat'))
                    ->sortable(),
                TextColumn::make('returned_at')->dateTime(config('ims.dateTimeFormat'))
                ->placeholder('-'),
                IconColumn::make('is_active')->boolean(),
            ])
            ->filters([
                SelectFilter::make('assignment_type')
                    ->options(AssignmentType::class),
                SelectFilter::make('asset_id')
                    ->relationship('asset', 'name'),
                TernaryFilter::make('is_active')
                    ->label('Active only'),
                Filter::make('assigned_at')
                    ->form([
                        DatePicker::make('from'),
                        DatePicker::make('to'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn($q, $date) => $q->whereDate('assigned_at', '>=', $date))
                            ->when($data['to'], fn($q, $date) => $q->whereDate('assigned_at', '<=', $date));
                    }),
            ])
            ->recordActions([
                Action::make('return')
                    ->label('Return')
                    ->icon(Icons::RETURN)
                    ->requiresConfirmation()
                    ->action(function ($record, AssignmentService $assign): void {
                        try {
                            $assign->return($record);
                            Notification::make()->success()->title('Asset returned')->send();
                        } catch (\Exception $exception) {
                            Log::error('Failed to Return: ', [$exception->getMessage()]);
                        }
                    })
                    ->visible(fn(AssetAssignment $record) => $record->is_active && !$record->returned_at),
                ViewAction::make(),
                EditAction::make(),
            ])->defaultSort('created_at', 'DESC');
    }
}
