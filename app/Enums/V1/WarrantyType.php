<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum WarrantyType: string implements HasLabel
{
    case MANUFACTURER = 'manufacturer';
    case EXTENDED = 'extended';
    case THIRD_PARTY = 'third_party';
    case IN_HOUSE = 'in_house';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::MANUFACTURER => 'Manufacturer',
            self::EXTENDED => 'Extended',
            self::THIRD_PARTY => 'Third Party',
            self::IN_HOUSE => 'In House',
        };
    }
}
