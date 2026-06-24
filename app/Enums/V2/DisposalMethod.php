<?php

namespace App\Enums\V2;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum DisposalMethod: string implements HasLabel
{
    case SELL = 'sell';
    case DONATE = 'donate';
    case SCRAP = 'scrap';
    case RECYCLE = 'recycle';
    case RETURN_TO_VENDOR = 'return_to_vendor';

    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::SELL => 'Sell',
            self::DONATE => 'Donate',
            self::SCRAP => 'Scrap',
            self::RECYCLE => 'Recycle',
            self::RETURN_TO_VENDOR => 'Return to Vendor',
        };
    }
}
