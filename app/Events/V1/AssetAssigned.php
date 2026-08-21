<?php

namespace App\Events\V1;

use App\Models\V1\AssetAssignment;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AssetAssigned
{
    use Dispatchable, SerializesModels;

    public function __construct(public AssetAssignment $assignment) {}
}
