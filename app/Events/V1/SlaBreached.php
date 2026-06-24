<?php

namespace App\Events\V1;

use App\Models\V1\WorkOrder;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SlaBreached
{
    use Dispatchable, SerializesModels;
    public function __construct(public WorkOrder $workOrder, public string $type) {}

    public function toAlert(): array
    {
        return [
            'asset_id' => $this->workOrder->asset_id,
            'alert_type' => 'sla_breach',
            'severity' => 'high',
            'title' => 'SLA Breach',
            'message' => "Work order {$this->workOrder->work_order_number} breached {$this->type} SLA.",
        ];
    }
}
