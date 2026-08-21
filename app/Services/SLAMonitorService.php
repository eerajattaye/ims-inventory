<?php

namespace App\Services;

use App\Enums\V1\WorkOrderPriority;
use App\Events\V1\SlaBreached;
use App\Models\V1\SlaDefinition;
use App\Models\V1\WorkOrder;

class SLAMonitorService
{
    public static function applySlaToWorkOrder(WorkOrder $workOrder): void
    {
        $criticality = match ($workOrder->priority) {
            WorkOrderPriority::P1 => 'critical',
            WorkOrderPriority::P2 => 'high',
            WorkOrderPriority::P3 => 'medium',
            WorkOrderPriority::P4 => 'low',
        };

        $sla = SlaDefinition::where('applicable_to', 'work_order')
            ->where('criticality', $criticality)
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
        WorkOrder::whereIn('status', ['submitted', 'approved', 'in_progress'])
            ->whereNotNull('sla_response_by')
            ->where('sla_response_by', '<', now())
            ->whereNull('started_at') // not yet started
            ->chunkById(200, static function ($workOrders): void {
                foreach ($workOrders as $workOrder) {
                    SlaBreached::dispatch($workOrder, 'response');
                }
            });

        // Resolution SLA breach
        WorkOrder::whereIn('status', ['in_progress', 'on_hold'])
            ->whereNotNull('sla_resolve_by')
            ->where('sla_resolve_by', '<', now())
            ->whereNull('completed_at')
            ->chunkById(200, static function ($workOrders): void {
                foreach ($workOrders as $workOrder) {
                    SlaBreached::dispatch($workOrder, 'resolution');
                }
            });
    }
}
