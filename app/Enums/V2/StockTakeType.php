<?php

namespace App\Enums\V2;

enum StockTakeType: string
{
    case FULL = 'full';
    case CYCLE = 'cycle';
    case SPOT = 'spot';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
