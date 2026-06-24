<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum LifecyclePhase: string implements HasLabel
{
    case PROCUREMENT = 'procurement';
    case RECEIPT = 'receipt';
    case DEPLOYMENT = 'deployment';
    case OPERATION = 'operation';
    case MAINTENANCE = 'maintenance';
    case UPGRADE = 'upgrade';
    case DECOMMISSION = 'decommission';
    case DISPOSAL = 'disposal';

    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::PROCUREMENT => 'Procurement',
            self::RECEIPT => 'Receipt',
            self::DEPLOYMENT => 'Deployment',
            self::OPERATION => 'Operation',
            self::MAINTENANCE => 'Maintenance',
            self::UPGRADE => 'Upgrade',
            self::DECOMMISSION => 'Decommission',
            self::DISPOSAL => 'Disposal',
        };
    }
}
