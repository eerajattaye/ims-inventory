<?php

namespace App\Listeners;

use App\Enums\V1\LifecyclePhase;
use App\Events\V1\AssetStatusChanged;

class UpdateAssetLifecyclePhase
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
    }

    /**
     * Handle the event.
     */
    public function handle(AssetStatusChanged $event): void
    {
        $phaseMap = [
            'ordered' => LifecyclePhase::PROCUREMENT->value,
            'received' => LifecyclePhase::RECEIPT->value,
            'deployed' => LifecyclePhase::DEPLOYMENT->value,
            'in_use' => LifecyclePhase::OPERATION->value,
            'under_maintenance' => LifecyclePhase::MAINTENANCE->value,
            'retired' => LifecyclePhase::DECOMMISSION->value,
            'disposed' => LifecyclePhase::DISPOSAL->value,
        ];

        if (isset($phaseMap[$event->newStatus])) {
            $event->asset->lifecycle_phase = $phaseMap[$event->newStatus];
            $event->asset->saveQuietly();
        }
    }
}
