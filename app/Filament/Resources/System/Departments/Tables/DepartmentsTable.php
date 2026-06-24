<?php

namespace App\Filament\Resources\System\Departments\Tables;

use App\Enums\Icons;
use App\Models\V1\Department;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

class DepartmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('parentDepartment.name')->label('Parent'),
                TextColumn::make('headUser.name')->label('Head'),
                TextColumn::make('cost_center'),
                TextColumn::make('assets_count')
                    ->label(fn() => new HtmlString(Blade::render('<x-filament::icon-button tooltip="Asset" icon="phosphor-' . Icons::ASSET->value . '"/>')))
                    ->counts('assets')
                    ->badge()
                    ->color('gray')
                    ->sortable(),
                IconColumn::make('is_active')->boolean(),
            ])
            ->filters([
                TernaryFilter::make('is_active'),
                Filter::make('has_parent')
                    ->query(fn(Builder $query): Builder => $query->whereNotNull('parent_department_id')),
                Filter::make('has_budget')
                    ->query(fn(Builder $query): Builder => $query->whereNotNull('budget_allocation')),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('set_head')
                    ->label('Set Head')
                    ->icon('heroicon-o-user')
                    ->modalWidth('lg')
                    ->schema([
                        Select::make('head_user_id')
                            ->relationship('headUser', 'name')
                            ->label('Department Head')
                            ->required(),
                    ])
                    ->action(function (Department $record, array $data): void {
                        $record->head_user_id = $data['head_user_id'];
                        $record->save();
                        Notification::make()
                            ->success()
                            ->title('Department head updated')
                            ->send();
                    }),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_activate')
                        ->label('Activate')
                        ->action(fn($records) => $records->each->update(['is_active' => true])),
                    BulkAction::make('bulk_deactivate')
                        ->label('Deactivate')
                        ->action(fn($records) => $records->each->update(['is_active' => false])),
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
