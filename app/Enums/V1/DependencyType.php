<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum DependencyType: string implements HasLabel, HasColor
{
    case REQUIRES = 'requires';
    case POWERED_BY = 'powered_by';
    case CONNECTED_TO = 'connected_to';
    case UPSTREAM_OF = 'upstream_of';
    case DOWNSTREAM_OF = 'downstream_of';
    case CLUSTERED_WITH = 'clustered_with';
    case BACKED_UP_BY = 'backed_up_by';
    case FAILOVER_FOR = 'failover_for';
    case PART_OF = 'part_of';


    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::REQUIRES => 'Requires',
            self::POWERED_BY => 'Powered by',
            self::CONNECTED_TO => 'Connected to',
            self::UPSTREAM_OF => 'Upstream of',
            self::DOWNSTREAM_OF => 'Downstream of',
            self::CLUSTERED_WITH => 'Clustered with',
            self::BACKED_UP_BY => 'Backed up by',
            self::FAILOVER_FOR => 'Failover for',
            self::PART_OF => 'Part',
        };
    }

    public function getColor(): string|array|null
    {
        // TODO: Implement getColor() method.
    }
}
