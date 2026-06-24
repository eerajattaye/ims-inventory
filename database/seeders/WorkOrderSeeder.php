<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\V1\Asset;
use App\Models\V1\Location;
use App\Models\V1\WorkOrder;
use App\Services\SLAMonitorService;
use Illuminate\Database\Seeder;

class WorkOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $asset = Asset::where('asset_tag', 'SRV-001')->first();
        $dcLocation = Location::where('code', 'DC-01')->first();
        $netEng = User::where('email', 'net.eng@example.com')->first();
        $itManager = User::where('email', 'it.manager@example.com')->first();

        $workOrders = [
            [
                'work_order_number' => 'WO-001',
                'title' => 'Replace failed disk in Database Server',
                'type' => 'maintenance',
                'status' => 'in_progress',
                'priority' => 'p2',
                'asset_id' => $asset?->id,
                'location_id' => $dcLocation?->id,
                'assigned_to' => $netEng?->id,
                'requested_by' => $itManager?->id,
                'due_at' => now()->addDays(2),
                'description' => 'Disk in slot 3 showing predictive failure.',
                'submitted_at' => now()->subDays(1),
                'started_at' => now(),
            ],
            [
                'work_order_number' => 'WO-002',
                'title' => 'Rack cooling malfunction',
                'type' => 'incident',
                'status' => 'submitted',
                'priority' => 'p1',
                'location_id' => $dcLocation?->id,
                'assigned_to' => $netEng?->id,
                'due_at' => now()->addHours(6),
                'description' => 'Temperature in Rack A12 above threshold.',
                'submitted_at' => now(),
            ],
        ];

        foreach ($workOrders as $wo) {
            $created = WorkOrder::create($wo);
            SLAMonitorService::applySlaToWorkOrder($created);
        }
    }
}
