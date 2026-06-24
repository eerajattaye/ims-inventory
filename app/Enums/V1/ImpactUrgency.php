<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum ImpactUrgency: string implements HasLabel, HasColor
{
    case HIGH = 'high';
    case MEDIUM = 'medium';
    case LOW = 'low';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::HIGH => 'High',
            self::MEDIUM => 'Medium',
            self::LOW => 'Low',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this){
            self::HIGH => 'danger',
            self::MEDIUM => 'info',
            self::LOW => 'success',
        };
    }
}
