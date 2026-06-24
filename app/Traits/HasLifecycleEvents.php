<?php

namespace App\Traits;

use App\Models\V1\AssetLifecycleEvent;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasLifecycleEvents
{
    public function lifecycleEvents(): MorphMany
    {
        return $this->morphMany(AssetLifecycleEvent::class, 'trackable');
    }

    public function recordLifecycleEvent(
        string  $eventType,
        ?string $from = null,
        ?string $to = null,
        array   $data = []
    ): void
    {
        $this->lifecycleEvents()->create([
            'event_type' => $eventType,
            'from_status' => $from,
            'to_status' => $to,
            'event_data' => $data,
            'event_at' => now(),
        ]);
    }
}
