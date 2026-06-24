<?php

namespace App\Events\V1;

use App\Models\V1\Warranty;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class WarrantyExpired
{
    use Dispatchable, SerializesModels;
    public function __construct(public Warranty $warranty) {}

    public function toAlert(): array {
        return [
            'asset_id' => $this->warranty->asset_id,
            'alert_type' => 'warranty_expired',
            'severity' => 'medium',
            'title' => 'Warranty Expired',
            'message' => "Warranty for asset {$this->warranty->asset->name} has expired.",
        ];
    }
}
