<?php

namespace App\DTOs;

use App\Models\V1\Asset;
use App\Models\V1\Location;

class AssetTransferRequestDTO
{
    public function __construct(
        public Asset $asset,
        public Location $toLocation,
        public string $reason,
        public ?string $transferMethod = null,
        public ?string $trackingNumber = null,
        public ?string $notes = null
    ) {
    }
}
