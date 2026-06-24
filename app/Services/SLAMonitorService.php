<?php

namespace App\Services;

use App\Events\V1\SlaBreached;
use App\Models\V1\SlaDefinition;
use App\Models\V1\WorkOrder;

class SLAMonitorService
{
    public static function applySlaToWorkOrder(WorkOrder $workOrder): void
    {
        $sla = SlaDefinition::where('applicable_to', 'work_order')
            ->where('criticality', $workOrder->priority) // map priority to criticality
            ->where('is_active', true)
            ->first();

        if ($sla) {
            $workOrder->sla_response_by = now()->addMinutes($sla->response_time_minutes);
            $workOrder->sla_resolve_by = now()->addMinutes($sla->resolution_time_minutes);
            $workOrder->save();
        }
    }

    public static function checkBreaches(): void
    {
        // Response SLA breach
        $breachedResponse = WorkOrder::whereIn('status', ['submitted', 'approved', 'in_progress'])
            ->whereNotNull('sla_response_by')
            ->where('sla_response_by', '<', now())
            ->whereNull('started_at') // not yet started
            ->get();

        foreach ($breachedResponse as $wo) {
            event(new SlaBreached($wo, 'response'));
        }

        // Resolution SLA breach
        $breachedResolution = WorkOrder::whereIn('status', ['in_progress', 'on_hold'])
            ->whereNotNull('sla_resolve_by')
            ->where('sla_resolve_by', '<', now())
            ->whereNull('completed_at')
            ->get();

        foreach ($breachedResolution as $wo) {
            event(new SlaBreached($wo, 'resolution'));
        }
    }
}
