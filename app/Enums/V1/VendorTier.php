<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum VendorTier: string implements HasLabel, HasColor
{
    case STANDARD = 'standard';
    case PREFERRED = 'preferred';
    case STRATEGIC = 'strategic';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::STANDARD => 'Standard',
            self::PREFERRED => 'Preferred',
            self::STRATEGIC => 'Strategic',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::STANDARD => 'primary',
            self::PREFERRED => 'info',
            self::STRATEGIC => 'warning',
        };
    }
}
