<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum Ownership: string implements HasLabel
{
    case OWNED = 'owned';
    case LEASED = 'leased';
    case RENTED = 'rented';
    case LOANED = 'loaned';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::OWNED => 'Owned',
            self::LEASED => 'Leased',
            self::RENTED => 'Rented',
            self::LOANED => 'Loaned',
        };
    }
}
