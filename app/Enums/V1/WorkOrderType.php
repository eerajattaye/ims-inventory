<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum WorkOrderType: string implements HasLabel
{
    case INCIDENT = 'incident';
    case PROBLEM = 'problem';
    case CHANGE = 'change';
    case RELEASE = 'release';
    case MAINTENANCE = 'maintenance';
    case INSTALLATION = 'installation';
    case DECOMMISSION = 'decommission';
    case AUDIT = 'audit';

    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::INCIDENT => 'Incident',
            self::PROBLEM => 'Problem',
            self::CHANGE => 'Change',
            self::RELEASE => 'Release',
            self::MAINTENANCE => 'Maintenance',
            self::INSTALLATION => 'Installation',
            self::DECOMMISSION => 'Decommission',
            self::AUDIT => 'Audit',
        };
    }
}
