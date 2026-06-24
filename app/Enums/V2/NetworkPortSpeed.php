<?php

namespace App\Enums\V2;

enum NetworkPortSpeed: string
{
    case SPEED_10M = '10m';
    case SPEED_100M = '100m';
    case SPEED_1G = '1g';
    case SPEED_10G = '10g';
    case SPEED_25G = '25g';
    case SPEED_40G = '40g';
    case SPEED_100G = '100g';
    case SPEED_400G = '400g';
    public function label(): string
    {
        return $this->value;
    }
}
