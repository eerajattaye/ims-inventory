<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum AssetAccessoryStatus: string implements HasLabel, HasColor
{
    case ATTACHED = 'attached';
    case DETACHED = 'detached';
    case LOST = 'lost';
    case DAMAGED = 'damaged';

    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::ATTACHED => 'Attached',
            self::DETACHED => 'Detached',
            self::LOST => 'Lost',
            self::DAMAGED => 'Damaged',
        };
    }

    #[Override]
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::ATTACHED => 'success',
            self::DETACHED => 'warning',
            self::LOST => 'danger',
            self::DAMAGED => 'danger',
        };
    }
}
