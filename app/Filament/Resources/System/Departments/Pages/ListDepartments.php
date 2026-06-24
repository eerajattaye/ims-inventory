<?php

namespace App\Filament\Resources\System\Departments\Pages;

use App\Filament\Resources\System\Departments\DepartmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDepartments extends ListRecords
{
    protected static string $resource = DepartmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Department'),
        ];
    }
}
