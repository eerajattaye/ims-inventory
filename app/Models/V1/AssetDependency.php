<?php

namespace App\Models\V1;

use App\Enums\V1\Criticality;
use App\Enums\V1\DependencyType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetDependency extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected $casts = [
        'metadata' => 'array',
        'dependency_type' => DependencyType::class,
        'criticality' => Criticality::class,
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    public function dependsOnAsset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'depends_on_asset_id');
    }

    // Scopes
    public function scopeForAsset($query, string $assetId)
    {
        return $query->where('asset_id', $assetId);
    }

    public function scopeIncomingDependencies($query, string $assetId)
    {
        return $query->where('depends_on_asset_id', $assetId);
    }

    public function scopeCriticalOnly($query)
    {
        return $query->where('criticality', Criticality::CRITICAL);
    }

    // Business Logic
    public function wouldCreateCircularDependency(): bool
    {
        if ($this->asset_id === $this->depends_on_asset_id) {
            return true; // Self-loop
        }

        $visited = [];
        $queue = [$this->depends_on_asset_id];

        while ($queue) {
            $current = array_shift($queue);
            if ($current === $this->asset_id) return true;
            if (in_array($current, $visited)) continue;

            $visited[] = $current;
            $next = self::where('asset_id', $current)->pluck('depends_on_asset_id')->toArray();
            $queue = array_merge($queue, $next);
        }

        return false;
    }

    public function getImpactChain(): \Illuminate\Support\Collection
    {
        $chain = collect();
        $queue = [$this->asset_id];
        $visited = [];

        while ($queue) {
            $current = array_shift($queue);
            if (in_array($current, $visited, true)) {
                continue;
            }
            $visited[] = $current;

            $asset = Asset::find($current);
            if ($asset) {
                $chain->push($asset);
            }

            $dependents = self::where('depends_on_asset_id', $current)->pluck('asset_id')->toArray();
            $queue = array_merge($queue, $dependents);
        }

        return $chain;
    }
}
