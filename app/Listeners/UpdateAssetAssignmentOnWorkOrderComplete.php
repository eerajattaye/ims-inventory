<?php

namespace App\Listeners;

use App\Events\V1\WorkOrderCompleted;

class UpdateAssetAssignmentOnWorkOrderComplete
{
    public function handle(WorkOrderCompleted $event): void
    {
        if (!$event->workOrder->asset_id) {
            return;
        }
        // If work order involves an asset, return it from assignment
        if ($event->workOrder->asset_id) {
            $assignment = $event->workOrder->asset->activeAssignment();
            if ($assignment && $assignment->assignable_type === 'App\Models\V1\WorkOrder' && $assignment->assignable_id === $event->workOrder->id) {
                $assignment->return();
            }
        }
    }
}
