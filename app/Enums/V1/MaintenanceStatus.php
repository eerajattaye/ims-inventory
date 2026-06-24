<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum MaintenanceStatus: string implements HasLabel, HasColor
{
    case SCHEDULED = 'scheduled';
    case IN_PROGRESS = 'in_progress';
    case COMPLETED = 'completed';
    case DEFERRED = 'deferred';
    case CANCELLED = 'cancelled';

    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::SCHEDULED => 'Scheduled',
            self::IN_PROGRESS => 'In Progress',
            self::COMPLETED => 'Completed',
            self::DEFERRED => 'Deferred',
            self::CANCELLED => 'Cancelled',
        };
    }

    #[Override]
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::SCHEDULED => 'info',
            self::IN_PROGRESS => 'warning',
            self::COMPLETED => 'success',
            self::DEFERRED => 'gray',
            self::CANCELLED => 'danger',
        };
    }
}
