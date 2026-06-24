<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum WorkOrderPriority: string implements HasColor, HasLabel
{
    case P1 = 'p1';
    case P2 = 'p2';
    case P3 = 'p3';
    case P4 = 'p4';

    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::P1 => 'P1',
            self::P2 => 'P2',
            self::P3 => 'P3',
            self::P4 => 'P4',
        };
    }

    #[Override]
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::P1 => 'danger',
            self::P2 => 'warning',
            self::P3 => 'info',
            self::P4 => 'success',
        };
    }
}
