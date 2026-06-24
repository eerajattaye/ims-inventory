<?php

namespace App\Events\V1;

use App\Models\V1\Asset;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AssetStatusChanged
{
    use Dispatchable, SerializesModels;

    public function __construct(public Asset $asset, public string $oldStatus, public string $newStatus) {}
}
