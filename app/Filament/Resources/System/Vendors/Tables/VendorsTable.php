<?php

namespace App\Filament\Resources\System\Vendors\Tables;

use App\Enums\V1\VendorTier;
use App\Models\V1\Vendor;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class VendorsTable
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
                TextColumn::make('vendor_tier')->badge(),
                IconColumn::make('is_active')
                    ->label('Is Active')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('vendor_tier')
                    ->options(VendorTier::class),
                TernaryFilter::make('is_active')
                    ->label('Active only')
                    ->queries(
                        true: fn($query) => $query->where('is_active', true),
                        false: fn($query) => $query->where('is_active', false),
                    ),
                TrashedFilter::make(),
            ])
            ->recordActions([
//                Action::make('update_rating')
//                    ->label('Update Rating')
//                    ->icon('heroicon-o-star')
//                    ->schema([
//                        TextInput::make('performance_rating')
//                            ->numeric()
//                            ->required()
//                            ->minValue(0)
//                            ->maxValue(100)
//                            ->default(fn(Vendor $record) => $record->performance_rating),
//                        Textarea::make('notes'),
//                    ])
//                    ->action(function (Vendor $record, array $data): void {
//                        $record->performance_rating = $data['performance_rating'];
//                        $record->save();
//                        Notification::make()
//                            ->success()
//                            ->title('Rating updated')
//                            ->body("Vendor {$record->name} now has rating {$data['performance_rating']}/100")
//                            ->send();
//                    }),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_activate')
                        ->label('Activate')
                        ->action(fn($records) => $records->each->update(['is_active' => true]))
                        ->requiresConfirmation(),
                    BulkAction::make('bulk_deactivate')
                        ->label('Deactivate')
                        ->action(fn($records) => $records->each->update(['is_active' => false]))
                        ->requiresConfirmation(),
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
