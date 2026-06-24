<?php

namespace App\Enums\V1;

enum RecoveryTestStatus: string
{
    case PENDING = 'pending';
    case IN_PROGRESS = 'in_progress';
    case SUCCESSFUL = 'successful';
    case FAILED = 'failed';
    case PARTIAL = 'partial';

    public function label(): string
    {
        return ucfirst(str_replace('_', ' ', $this->value));
    }

    public function color(): string
    {
        return match($this) {
            self::PENDING => 'gray',
            self::IN_PROGRESS => 'info',
            self::SUCCESSFUL => 'success',
            self::FAILED => 'danger',
            self::PARTIAL => 'warning',
        };
    }
}
