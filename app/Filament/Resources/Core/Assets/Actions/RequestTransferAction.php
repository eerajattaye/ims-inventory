<?php

namespace App\Filament\Resources\Core\Assets\Actions;

use App\DTOs\AssetTransferRequestDTO;
use App\Enums\Icons;
use App\Models\V1\Asset;
use App\Models\V1\Location;
use App\Services\V1\AssetTransferService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Override;

class RequestTransferAction extends Action
{
    #[Override]
    public static function make(?string $name = null): static
    {
        return parent::make($name)->label('Request Transfer')
            ->icon(Icons::TRANSFER)
            ->color('gray')
            ->modalWidth('lg')
            ->schema([
                Select::make('to_location_id')
                    ->label('Destination Location')
                    ->options(Location::where('is_active', true)->pluck('name', 'id'))
                    ->required()
                    ->afterStateUpdated(function ($state, $record, Get $get, Set $set): void {
                        if ($state) {
                            if ($record->location_id === $state) {
                                Notification::make()
                                    ->title('Error')
                                    ->body('Destination location cannot be the same as the asset\'s current location.')
                                    ->danger()
                                    ->send();
                                $set('to_location_id', null);
                            }
                        }
                    })
                    ->live(onBlur: true),
                Textarea::make('reason')
                    ->required()
                    ->rows(3)
                    ->placeholder('Explain the reason for this asset transfer...'),
                TextInput::make('transfer_method')
                    ->label('Transfer Method')
                    ->placeholder('Courier, Internal Transport, Shipment')
                    ->maxLength(100),
                TextInput::make('tracking_number')
                    ->label('Tracking Number')
                    ->placeholder('Optional shipment tracking ID')
                    ->maxLength(100),
            ])
            ->action(function (Asset $record, array $data): void {
                $toLocation = Location::find($data['to_location_id']);
                AssetTransferService::requestTransfer(
                    new AssetTransferRequestDTO(
                        asset: $record,
                        toLocation: $toLocation,
                        reason: $data['reason'],
                        transferMethod: $data['transfer_method'],
                        trackingNumber: $data['transfer_number'],
                    ));
                Notification::make()->success()->title('Transfer request submitted')->send();
            })
            ->visible(fn (Asset $record) => ! $record->assignments()->where('is_active', true)->exists());
    }
}
