<?php

namespace App\Enums\V2;

enum StockTakeItemStatus: string
{
    case PENDING = 'pending';
    case COUNTED = 'counted';
    case APPROVED = 'approved';
    case ADJUSTED = 'adjusted';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'gray',
            self::COUNTED => 'warning',
            self::APPROVED => 'info',
            self::ADJUSTED => 'success',
        };
    }
}
