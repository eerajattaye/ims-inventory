<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum AssetComponentStatus: string implements HasLabel, HasColor
{
    case OPERATIONAL = 'operational';
    case DEGRADED = 'degraded';
    case FAILED = 'failed';
    case REPLACED = 'replaced';
    case REMOVED = 'removed';

    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match($this) {
            self::OPERATIONAL => 'Operational',
            self::DEGRADED => 'Degraded',
            self::FAILED => 'Failed',
            self::REPLACED => 'Replaced',
            self::REMOVED => 'Removed',
        };
    }

    #[Override]
    public function getColor(): string|array|null
    {
        return match($this) {
            self::OPERATIONAL => 'success',
            self::DEGRADED => 'warning',
            self::FAILED => 'danger',
            self::REPLACED => 'info',
            self::REMOVED => 'gray',
        };
    }
}
