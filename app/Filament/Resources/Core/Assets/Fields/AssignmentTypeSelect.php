<?php

namespace App\Filament\Resources\Core\Assets\Fields;

use App\Enums\V1\AssignmentType;
use Filament\Forms\Components\ToggleButtons;

class AssignmentTypeSelect extends ToggleButtons
{
    public static function make(?string $name = null): static
    {
        return parent::make($name)
            ->options(AssignmentType::class)
            ->grouped()
            ->required()
            ->reactive()
            ->default(AssignmentType::USER)
            ->label('Assignment Type');
    }
}
