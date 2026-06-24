<?php

namespace App\Enums\V2;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum RackType: string implements HasLabel

{
    case OPEN = 'open';
    case ENCLOSED = 'enclosed';
    case WALL_MOUNT = 'wall_mount';

    public function getLabel(): string|Htmlable|null
    {
       return match($this) {
           self::OPEN => 'Open',
           self::ENCLOSED => 'Enclosed',
           self::WALL_MOUNT => 'Wall Mount',
       };
    }
}
