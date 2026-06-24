<?php

namespace App\Models\V1;

use App\Models\V1\Asset;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class AssetMetric extends Model
{
    use HasUuids;

    protected $guarded = [];
    protected $casts = [
        'metadata' => 'array',
        'measured_at' => 'datetime',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
