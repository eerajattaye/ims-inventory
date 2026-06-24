<?php

namespace App\Filament\Resources\Core\AssetAssignments\Pages;

use App\Filament\Resources\Core\AssetAssignments\AssetAssignmentResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAssetAssignment extends ViewRecord
{
    protected static string $resource = AssetAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
