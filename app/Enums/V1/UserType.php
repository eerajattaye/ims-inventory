<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum UserType: string implements HasLabel, HasColor
{
    case ADMIN = 'admin';
    case MANAGER = 'manager';
    case TECHNICIAN = 'technician';
    case VIEWER = 'viewer';

    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::ADMIN => 'Admin',
            self::MANAGER => 'Manager',
            self::TECHNICIAN => 'Technician',
            self::VIEWER => 'Viewer',
        };
    }

    #[Override]
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::ADMIN => 'danger',
            self::MANAGER => 'warning',
            self::TECHNICIAN => 'info',
            self::VIEWER => 'gray',
        };
    }
}
