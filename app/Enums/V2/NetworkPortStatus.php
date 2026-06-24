<?php

namespace App\Enums\V2;

enum NetworkPortStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case DISABLED = 'disabled';
    case ERROR = 'error';
    case RESERVED = 'reserved';
    public function label(): string
    {
        return ucfirst($this->value);
    }
}
