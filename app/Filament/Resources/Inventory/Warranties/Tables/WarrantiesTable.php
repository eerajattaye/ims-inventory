<?php

namespace App\Filament\Resources\Inventory\Warranties\Tables;

use App\Enums\V1\WarrantyStatus;
use App\Enums\V1\WarrantyType;
use App\Models\V1\Warranty;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;

class WarrantiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('warranty_number')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('asset.asset_tag')
                    ->label('Asset Tag')
                    ->searchable(),
                TextColumn::make('asset.name')
                    ->label('Asset Name')
                    ->searchable(),
                TextColumn::make('type')->badge(),
                TextColumn::make('coverage_level')->badge(),
                TextColumn::make('status')->badge(),
                TextColumn::make('start_date')->date(),
                TextColumn::make('end_date')->date(),
                TextColumn::make('days_remaining')
                    ->label('Days Left')
                    ->state(fn(Warranty $record): string => $record->status === 'active' ? max(0, \Carbon\Carbon::parse($record->end_date)->diffInDays(now())) : 'N/A')
                    ->color(fn($state) => is_numeric($state) && $state <= 30 ? 'danger' : 'success'),
                IconColumn::make('auto_renew')->boolean(),
            ])
            ->filters([
                SelectFilter::make('type')->options(WarrantyType::class),
                SelectFilter::make('status')->options(WarrantyStatus::class),
                SelectFilter::make('asset_id')->relationship('asset', 'name'),
                SelectFilter::make('vendor_id')->relationship('vendor', 'name'),
                Filter::make('expired')
                    ->label('Expired')
                    ->query(fn(Builder $query): Builder => $query->where('status', 'expired')),
                Filter::make('expiring_soon')
                    ->label('Expiring in 30 days')
                    ->query(fn(Builder $query): Builder => $query->where('status', 'active')->whereDate('end_date', '<=', now()->addDays(30))),
            ])
            ->recordActions([
                Action::make('mark_claimed')
                    ->label('Mark Claimed')
                    ->icon('heroicon-o-document-text')
                    ->requiresConfirmation()
                    ->schema([
                        TextInput::make('claim_description')->required(),
                        DatePicker::make('claim_date')->default(now()),
                    ])
                    ->action(function (Warranty $record, array $data): void {
                        $history = $record->claim_history ?? [];
                        $history[] = [
                            'date' => $data['claim_date'],
                            'description' => $data['claim_description'],
                            'status' => 'claimed'
                        ];
                        $record->claim_history = $history;
                        $record->status = WarrantyStatus::CLAIMED;
                        $record->save();
                        Notification::make()->success()->title('Warranty marked as claimed')->send();
                    })->visible(fn($record) => $record->status !== WarrantyStatus::CLAIMED),
                Action::make('void')
                    ->label('Void')
                    ->icon('heroicon-no-symbol')
                    ->requiresConfirmation()
                    ->action(function (Warranty $record): void {
                        $record->status = WarrantyStatus::VOIDED;
                        $record->save();
                        Notification::make()->warning()->title('Warranty voided')->send();
                    })
                    ->visible(fn(Warranty $record) => $record->status === WarrantyStatus::ACTIVE->value),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_extend')
                        ->label('Extend Expiry')
                        ->form([
                            DatePicker::make('new_end_date')->required(),
                        ])
                        ->action(fn($records, array $data) => $records->each(function ($record) use ($data): void {
                            $record->end_date = $data['new_end_date'];
                            $record->duration_months = \Carbon\Carbon::parse($record->start_date)->diffInMonths(\Carbon\Carbon::parse($data['new_end_date']));
                            $record->save();
                        })),
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
