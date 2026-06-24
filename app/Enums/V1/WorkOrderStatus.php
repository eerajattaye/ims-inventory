<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum WorkOrderStatus: string implements HasLabel, HasColor
{
    case DRAFT = 'draft';
    case SUBMITTED = 'submitted';
    case APPROVED = 'approved';
    case IN_PROGRESS = 'in_progress';
    case ON_HOLD = 'on_hold';
    case COMPLETED = 'completed';
    case CLOSED = 'closed';
    case CANCELLED = 'cancelled';

    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::SUBMITTED => 'Submitted',
            self::APPROVED => 'Approved',
            self::IN_PROGRESS => 'In Progress',
            self::ON_HOLD => 'On hold',
            self::COMPLETED => 'Completed',
            self::CLOSED => 'Closed',
            self::CANCELLED => 'Cancelled',
        };
    }

    #[Override]
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::COMPLETED => 'success',
            self::APPROVED => 'info',
            self::CANCELLED => 'danger',
            self::IN_PROGRESS => 'warning',
            self::DRAFT => 'gray',
            self::SUBMITTED => 'gray',
            self::ON_HOLD => 'gray',
            self::CLOSED => 'gray',
        };
    }
}
