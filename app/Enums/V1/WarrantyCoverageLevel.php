<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum WarrantyCoverageLevel: string implements HasLabel
{
    case FULL = 'full';
    case PARTIAL = 'partial';
    case PARTS_ONLY = 'parts_only';
    case LABOR_ONLY = 'labor_only';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
          self::FULL => 'Full',
          self::PARTIAL => 'Partial',
          self::PARTS_ONLY => 'Parts Only',
          self::LABOR_ONLY => 'Labor Only',
        };
    }
}
