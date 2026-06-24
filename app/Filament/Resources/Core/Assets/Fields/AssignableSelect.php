<?php

namespace App\Filament\Resources\Core\Assets\Fields;

use App\Enums\Icons;
use App\Enums\V1\AssignmentType;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;

class AssignableSelect extends Select
{
    public static function make(?string $name = null): static
    {
        return parent::make($name)
            ->label('Assign To')
            ->options(function (Get $get) {
                $type = $get('assignment_type');
                if (!$type) {
                    return [];
                }
                return match ($type->value) {
                    AssignmentType::USER->value => \App\Models\User::pluck('name', 'id'),
                    AssignmentType::DEPARTMENT->value => \App\Models\V1\Department::pluck('name', 'id'),
                    AssignmentType::LOCATION->value => \App\Models\V1\Location::pluck('name', 'id'),
                    default => [],
                };
            })
            ->prefixIcon(icon: function(Get $get) {
                $get('assignment_type');
                return match ($get('assignment_type')) {
                    AssignmentType::USER => Icons::USERS,
                    AssignmentType::DEPARTMENT => Icons::DEPARTMENT,
                    AssignmentType::LOCATION => Icons::LOCATION,
                    AssignmentType::WORK_ORDER => Icons::WORK_ORDER,
                };
            })
            ->preload(false)
            ->required();
    }
}
