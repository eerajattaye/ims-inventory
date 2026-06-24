<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum SoftwareLicenseType: string implements HasLabel
{
    case PERPETUAL = 'perpetual';
    case SUBSCRIPTION = 'subscription';
    case VOLUME = 'volume';
    case SITE = 'site';
    case ENTERPRISE = 'enterprise';
    case OEM = 'oem';
    case OPEN_SOURCE = 'open_source';
    case TRIAL = 'trial';

    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::PERPETUAL => 'Perpetual',
            self::SUBSCRIPTION => 'Subscription',
            self::VOLUME => 'Volume',
            self::SITE => 'Site',
            self::ENTERPRISE => 'Enterprise',
            self::OEM => 'OEM',
            self::OPEN_SOURCE => 'Open Source',
            self::TRIAL => 'Trial',
        };
    }
}
