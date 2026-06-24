<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum InventoryWarehouseType: string implements HasLabel, HasColor
{
    case MAIN = 'main';
    case SATELLITE = 'satellite';
    case STAGING = 'staging';
    case REPAIR = 'repair';
    case QUARANTINE = 'quarantine';

    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::MAIN => 'Main',
            self::SATELLITE => 'Satellite',
            self::STAGING => 'Staging',
            self::REPAIR => 'Repair',
            self::QUARANTINE => 'Quarantine',
        };
    }

    #[Override]
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::MAIN => 'success',
            self::SATELLITE => 'info',
            self::STAGING => 'warning',
            self::REPAIR => 'danger',
            self::QUARANTINE => 'gray',
        };
    }
}
