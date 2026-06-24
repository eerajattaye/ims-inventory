<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum SlaApplicableTo: string implements HasLabel
{
    case ASSET = 'asset';
    case WORK_ORDER = 'work_order';
    case SERVICE = 'service';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::ASSET => 'Asset',
            self::WORK_ORDER => 'Work Order',
            self::SERVICE => 'Service',
        };
    }
}
