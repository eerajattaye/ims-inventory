<?php

namespace App\Enums\V2;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum InventoryTransactionType: string implements HasColor, HasLabel
{
    case RECEIVE = 'receive';
    case ISSUE = 'issue';
    case TRANSFER = 'transfer';
    case RETURN = 'return';
    case ADJUSTMENT_ADD = 'adjustment_add';
    case ADJUSTMENT_SUBTRACT = 'adjustment_subtract';
    case WRITE_OFF = 'write_off';
    case RESERVATION = 'reservation';
    case RESERVATION_RELEASE = 'reservation_release';

    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::RECEIVE => 'Receive',
            self::ISSUE => 'Issue',
            self::TRANSFER => 'Transfer',
            self::RETURN => 'Return',
            self::ADJUSTMENT_ADD => 'Add Adjustment',
            self::ADJUSTMENT_SUBTRACT => 'Subtract Adjustment',
            self::WRITE_OFF => 'Write Off',
            self::RESERVATION => 'Reservation',
            self::RESERVATION_RELEASE => 'Release Reservation',
        };
    }

    #[Override]
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::RECEIVE => 'success',
            self::ISSUE => 'danger',
            self::TRANSFER => 'info',
            self::RETURN => 'warning',
            self::ADJUSTMENT_ADD => 'primary',
            self::ADJUSTMENT_SUBTRACT => 'gray',
            self::WRITE_OFF => 'gray',
            self::RESERVATION => 'purple',
            self::RESERVATION_RELEASE => 'purple',
        };
    }
}
