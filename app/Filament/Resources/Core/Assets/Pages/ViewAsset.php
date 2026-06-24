<?php

namespace App\Filament\Resources\Core\Assets\Pages;

use App\Enums\Icons;
use App\Filament\Resources\Core\Assets\Actions\AssetDeleteAction;
use App\Filament\Resources\Core\Assets\Actions\AssignAction;
use App\Filament\Resources\Core\Assets\Actions\ChangeStatusAction;
use App\Filament\Resources\Core\Assets\Actions\CheckWarrantyAction;
use App\Filament\Resources\Core\Assets\Actions\RequestDisposalAction;
use App\Filament\Resources\Core\Assets\Actions\RequestTransferAction;
use App\Filament\Resources\Core\Assets\Actions\UpdateDepreciationAction;
use App\Filament\Resources\Core\Assets\AssetResource;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAsset extends ViewRecord
{
    protected static string $resource = AssetResource::class;
    protected static string|BackedEnum|null $navigationIcon = Icons::VIEW;

    protected function getHeaderActions(): array
    {
        return [
            ActionGroup::make([
                EditAction::make()
                    ->visible(fn($record): bool => !$record->assignments()->where('is_active', true)->exists())
                    ->tooltip(
                        fn($record): ?string => $record->assignments()->where('is_active', true)->exists()
                        ? 'Cannot edit while asset is assigned. Please return the asset first.'
                        : null
                    ),
                AssetDeleteAction::make(),
                AssignAction::make('Assign'),
                ChangeStatusAction::make('Change Status'),
                RequestTransferAction::make('Request Transfer'),
                RequestDisposalAction::make('Disposal'),
                UpdateDepreciationAction::make('Update Depreciation'),
            ])->button()
        ];
    }
}
