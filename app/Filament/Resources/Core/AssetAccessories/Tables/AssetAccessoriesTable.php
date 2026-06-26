<?php

namespace App\Filament\Resources\Core\AssetAccessories\Tables;

use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkAction;
use App\Models\V1\AssetAccessory;
use App\Enums\V1\AssetAccessoryStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use ToneGabes\Filament\Icons\Enums\Phosphor;

class AssetAccessoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make("asset.name")
                    ->label("Asset")
                    ->searchable()
                    ->sortable(),
                TextColumn::make("name")->searchable()->sortable(),
                TextColumn::make("accessory_type")->label("Type"),
                TextColumn::make("manufacturer"),
                TextColumn::make("model"),
                TextColumn::make("quantity")->numeric(),
                TextColumn::make("status")->badge(),
                TextColumn::make("serial_number")->toggleable(
                    isToggledHiddenByDefault: true,
                ),
                TextColumn::make("created_at")->toggleable(
                    isToggledHiddenByDefault: true,
                ),
                TextColumn::make("updated_at")->toggleable(
                    isToggledHiddenByDefault: true,
                ),
            ])
            ->filters([
                SelectFilter::make("asset_id")
                    ->label("Asset")
                    ->relationship("asset", "name"),
                SelectFilter::make("status")->options(
                    AssetAccessoryStatus::class,
                ),
                SelectFilter::make("accessory_type")
                    ->label("Type")
                    ->options(
                        fn() => AssetAccessory::distinct()
                            ->pluck("accessory_type", "accessory_type")
                            ->toArray(),
                    ),
                TernaryFilter::make("has_serial")
                    ->label("Has Serial Number")
                    ->queries(
                        true: fn($query) => $query->whereNotNull(
                            "serial_number",
                        ),
                        false: fn($query) => $query->whereNull("serial_number"),
                    ),
            ])
            ->recordActions([
                Action::make("detach")
                    ->label("Detach")
                    ->icon("heroicon-o-arrow-left-start-on-rectangle")
                    ->requiresConfirmation()
                    ->action(function (AssetAccessory $record): void {
                        $record->status = AssetAccessoryStatus::DETACHED->value;
                        $record->save();
                        Notification::make()
                            ->warning()
                            ->title("Accessory detached")
                            ->send();
                    })
                    ->visible(
                        fn(AssetAccessory $record) => $record->status ===
                            AssetAccessoryStatus::ATTACHED->value,
                    ),
                Action::make("attach")
                    ->label("Attach")
                    ->icon("heroicon-o-arrow-right-start-on-rectangle")
                    ->requiresConfirmation()
                    ->action(function (AssetAccessory $record): void {
                        $record->status = AssetAccessoryStatus::ATTACHED->value;
                        $record->save();
                        Notification::make()
                            ->success()
                            ->title("Accessory attached")
                            ->send();
                    })
                    ->visible(
                        fn(AssetAccessory $record) => $record->status ===
                            AssetAccessoryStatus::DETACHED->value,
                    ),
                Action::make("mark_damaged")
                    ->label("Mark Damaged")
                    ->icon(Phosphor::ExclamationMarkDuotone)
                    ->color("danger")
                    ->requiresConfirmation()
                    ->action(function (AssetAccessory $record): void {
                        $record->status = AssetAccessoryStatus::DAMAGED->value;
                        $record->save();
                        Notification::make()
                            ->danger()
                            ->title("Accessory marked as damaged")
                            ->send();
                    })
                    ->visible(
                        fn($record) => !in_array($record->status->value, [
                            "damaged",
                            "lost",
                        ]),
                    ),
                Action::make("mark_lost")
                    ->label("Mark Lost")
                    ->icon(Phosphor::ProhibitDuotone)
                    ->color("gray")
                    ->requiresConfirmation()
                    ->action(function (AssetAccessory $record): void {
                        $record->status = AssetAccessoryStatus::LOST->value;
                        $record->save();
                        Notification::make()
                            ->warning()
                            ->title("Accessory marked as lost")
                            ->send();
                    })
                    ->visible(
                        fn(AssetAccessory $record) => !in_array(
                            $record->status->value,
                            ["damaged", "lost"],
                        ),
                    ),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make("bulk_detach")
                        ->label("Detach Selected")
                        ->action(
                            fn($records) => $records->each->update([
                                "status" =>
                                    AssetAccessoryStatus::DETACHED->value,
                            ]),
                        ),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
