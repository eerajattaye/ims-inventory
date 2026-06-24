<?php

namespace App\Models;

use App\Models\V1\Asset;
use App\Models\V1\Vendor;
use App\Models\V1\WorkOrder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Tag extends Model
{
    use HasUuids;

    protected $guarded = [];

    public function assets(): MorphToMany
    {
        return $this->morphedByMany(Asset::class, 'taggable');
    }

    public function workOrders(): MorphToMany
    {
        return $this->morphedByMany(WorkOrder::class, 'taggable');
    }

    public function vendors(): MorphToMany
    {
        return $this->morphedByMany(Vendor::class, 'taggable');
    }
}
