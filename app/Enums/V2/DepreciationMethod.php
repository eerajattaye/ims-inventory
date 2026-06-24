<?php

namespace App\Enums\V2;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum DepreciationMethod: string implements HasLabel, HasColor
{
    case STRAIGHT_LINE = 'straight_line';
    case DECLINING_BALANCE = 'declining_balance';
    case DOUBLE_DECLINING = 'double_declining';
    case SUM_OF_YEARS = 'sum_of_years';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::STRAIGHT_LINE => 'Straight Line',
            self::DECLINING_BALANCE => 'Declining Balance',
            self::DOUBLE_DECLINING => 'Double Declining',
            self::SUM_OF_YEARS => 'Sum of Years',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::STRAIGHT_LINE => 'success',
            self::DECLINING_BALANCE, self::DOUBLE_DECLINING => 'info',
            self::SUM_OF_YEARS => 'danger',
        };
    }
}
