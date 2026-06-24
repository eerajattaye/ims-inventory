<?php

namespace App\Enums\V2;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum AlertStatus: string implements HasLabel, HasColor
{
    case ACTIVE = 'active';
    case ACKNOWLEDGED = 'acknowledged';
    case RESOLVED = 'resolved';
    case DISMISSED = 'dismissed';


    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::ACTIVE => 'Active',
            self::ACKNOWLEDGED => 'Acknowledged',
            self::RESOLVED => 'Resolved',
            self::DISMISSED => 'Dismissed',
        };
    }

    #[Override]
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::ACTIVE => 'warning',
            self::ACKNOWLEDGED => 'info',
            self::RESOLVED => 'success',
            self::DISMISSED => 'danger',
        };
    }
}
