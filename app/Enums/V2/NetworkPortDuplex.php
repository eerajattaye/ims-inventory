<?php

namespace App\Enums\V2;

enum NetworkPortDuplex: string
{
    case FULL = 'full';
    case HALF = 'half';
    case AUTO = 'auto';
    public function label(): string
    {
        return ucfirst($this->value);
    }
}
