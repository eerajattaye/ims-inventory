<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum MaintenanceType: string implements HasLabel, HasColor
{
    case PREVENTIVE = 'preventive';
    case CORRECTIVE = 'corrective';
    case EMERGENCY = 'emergency';
    case PREDICTIVE = 'predictive';
    case INSPECTION = 'inspection';
    case CALIBRATION = 'calibration';
    case FIRMWARE_UPDATE = 'firmware_update';

    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::PREVENTIVE => 'Preventive',
            self::CORRECTIVE => 'Corrective',
            self::EMERGENCY => 'Emergency',
            self::PREDICTIVE => 'Predictive',
            self::INSPECTION => 'Inspection',
            self::CALIBRATION => 'Calibration',
            self::FIRMWARE_UPDATE => 'Firmware Update',
        };
    }

    #[Override]
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::PREVENTIVE => 'success',
            self::CORRECTIVE => 'warning',
            self::EMERGENCY => 'danger',
            self::PREDICTIVE => 'info',
            self::INSPECTION => 'primary',
            self::CALIBRATION => 'purple',
            self::FIRMWARE_UPDATE => 'gray',
        };
    }
}
