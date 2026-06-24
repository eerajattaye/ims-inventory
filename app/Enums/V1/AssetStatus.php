<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum AssetStatus: string implements HasColor, HasLabel
{
    case DRAFT = 'draft';
    case ORDERED = 'ordered';
    case RECEIVED = 'received';
    case IN_STORAGE = 'in_storage';
    case DEPLOYED = 'deployed';
    case IN_USE = 'in_use';
    case UNDER_MAINTENANCE = 'under_maintenance';
    case UNDER_REPAIR = 'under_repair';
    case RESERVED = 'reserved';
    case DISPOSED = 'disposed';
    case PENDING_DISPOSAL = 'pending_disposal';
    case RETIRED = 'retired';
    case LOST = 'lost';
    case STOLEN = 'stolen';
    case IN_TRANSIT = 'in_transit';

    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::ORDERED => 'Ordered',
            self::RECEIVED => 'Received',
            self::IN_STORAGE => 'In Storage',
            self::DEPLOYED => 'Deployed',
            self::IN_USE => 'In Use',
            self::UNDER_MAINTENANCE => 'Under Maintenance',
            self::UNDER_REPAIR => 'Under Repair',
            self::RESERVED => 'Reserved',
            self::DISPOSED => 'Disposed',
            self::PENDING_DISPOSAL => 'Pending Disposal',
            self::RETIRED => 'Retired',
            self::LOST => 'Lost',
            self::STOLEN => 'Stolen',
            self::IN_TRANSIT => 'In Transit',
        };
    }


    #[Override]
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::DRAFT, self::DISPOSED, self::RETIRED => 'gray',
            self::ORDERED, self::IN_TRANSIT => 'info',
            self::RECEIVED, self::DEPLOYED, self::IN_USE => 'success',
            self::IN_STORAGE => 'primary',
            self::UNDER_MAINTENANCE, self::PENDING_DISPOSAL, self::RESERVED => 'warning',
            self::UNDER_REPAIR, self::LOST, self::STOLEN => 'danger',
        };
    }
}
