<?php

namespace App\Filament\Resources\Core\AssetAssignments\Pages;

use App\Filament\Resources\Core\AssetAssignments\AssetAssignmentResource;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAssetAssignment extends EditRecord
{
    protected static string $resource = AssetAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
        ];
    }
}
