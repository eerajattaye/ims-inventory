<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;



enum EventType: string implements HasLabel, HasColor
{

    case STATUS_CHANGE = 'status_change';
    case PHASE_CHANGE = 'phase_change';
    case TRANSFER = 'transfer';
    case RETURN = 'return';
    case ASSIGNMENT = 'assignment';


    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::STATUS_CHANGE => 'Status Change',
            self::PHASE_CHANGE => 'Phase Change',
            self::TRANSFER => "Transfer",
            self::RETURN => 'Return',
            self::ASSIGNMENT => 'Assignement',
            default => $this

        };
    }

    #[Override]
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::STATUS_CHANGE, self::ASSIGNMENT => 'primary',
            self::PHASE_CHANGE => 'success',
            self::TRANSFER => "gray",
            self::RETURN => 'warning',
            default => 'gray'
        };
    }

}