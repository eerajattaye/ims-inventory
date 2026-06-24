<?php

namespace App\Enums\V1;

use App\Enums\Icons;
use App\Models\User;
use App\Models\V1\Department;
use App\Models\V1\Location;
use App\Models\V1\WorkOrder;
use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum AssignmentType: string implements HasLabel, HasIcon, HasColor
{
    case USER = User::class;
    case DEPARTMENT  = Department::class;
    case LOCATION = Location::class;
    case WORK_ORDER = WorkOrder::class;

    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::USER => 'User',
            self::DEPARTMENT => 'Department',
            self::LOCATION => 'Location',
            self::WORK_ORDER => 'Work Order',
        };
    }

    #[Override]
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::USER => 'primary',
            self::DEPARTMENT => 'info',
            self::LOCATION => 'success',
            self::WORK_ORDER => 'warning',
        };
    }

    #[Override]
    public function getIcon(): string|BackedEnum|Htmlable|null
    {

        return match ($this) {
            self::USER => 'phosphor-'.Icons::USERS->value,
            self::DEPARTMENT => 'phosphor-'.Icons::DEPARTMENT->value,
            self::LOCATION => 'phosphor-'.Icons::LOCATION->value,
            self::WORK_ORDER => 'phosphor-'.Icons::WORK_ORDER->value,
        };
    }

}
