<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum WarrantyStatus: string implements HasLabel
{
    case ACTIVE = 'active';
    case EXPIRED = 'expired';
    case VOIDED = 'voided';
    case CLAIMED = 'claimed';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::ACTIVE => 'Active',
            self::EXPIRED => 'Expired',
            self::VOIDED => 'Voided',
            self::CLAIMED => 'Claimed',
        };
    }
}
