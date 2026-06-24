<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum ProcurementOrderType: string implements HasLabel, HasColor
{
    case PURCHASE = 'purchase';
    case LEASE = 'lease';
    case RENTAL = 'rental';

    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::PURCHASE => 'Purchase',
            self::LEASE => 'Lease',
            self::RENTAL => 'Rental'
        };
    }

    #[Override]
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::PURCHASE => 'success',
            self::LEASE => 'info',
            self::RENTAL => 'warning'
        };
    }
}
