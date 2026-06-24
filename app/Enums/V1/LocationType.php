<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum LocationType: string implements HasColor, HasLabel
{
    case HEADQUARTERS = 'headquarters';
    case DATA_CENTER = 'data_center';
    case REGIONAL_OFFICE = 'regional_office';
    case CELL_TOWER = 'cell_tower';
    case EXCHANGE = 'exchange';
    case WAREHOUSE = 'warehouse';
    case CUSTOMER_SITE = 'customer_site';
    case POP = 'pop';

    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::HEADQUARTERS => 'Headquarters',
            self::DATA_CENTER => 'Data Center',
            self::REGIONAL_OFFICE => 'Regional Office',
            self::CELL_TOWER => 'Cell Tower',
            self::EXCHANGE => 'Exchange',
            self::WAREHOUSE => 'Warehouse',
            self::CUSTOMER_SITE => 'Customer Site',
            self::POP => 'Point of Presence',
        };
    }

    #[Override]
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::HEADQUARTERS => 'purple',
            self::DATA_CENTER => 'danger',
            self::REGIONAL_OFFICE => 'primary',
            self::WAREHOUSE => 'warning',
            self::CELL_TOWER => 'gray',
            self::EXCHANGE => 'info',
            self::CUSTOMER_SITE => 'success',
            self::POP => 'gray',
        };
    }
}
