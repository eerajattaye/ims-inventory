<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum MetricType: string implements HasLabel
{
    case CPU_USAGE = 'cpu_usage';
    case MEMORY_USAGE = 'memory_usage';
    case TEMPERATURE = 'temperature';
    case POWER_CONSUMPTION = 'power_consumption';
    case DISK_USAGE = 'disk_usage';
    case NETWORK_THROUGHPUT = 'network_throughput';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::CPU_USAGE => 'CPU Usage',
            self::MEMORY_USAGE => 'Memory Usage',
            self::TEMPERATURE => 'Temperature',
            self::POWER_CONSUMPTION => 'Power Consumption',
            self::DISK_USAGE => 'Disk Usage',
            self::NETWORK_THROUGHPUT => 'Network Throughput',
        };
    }
}
