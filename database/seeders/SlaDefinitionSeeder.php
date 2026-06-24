<?php

namespace Database\Seeders;

use App\Models\V1\SlaDefinition;
use Illuminate\Database\Seeder;

class SlaDefinitionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $slas = [
            ['name' => 'Critical Incident SLA', 'applicable_to' => 'work_order', 'criticality' => 'critical', 'response_time_minutes' => 15, 'resolution_time_minutes' => 60],
            ['name' => 'High Priority SLA', 'applicable_to' => 'work_order', 'criticality' => 'high', 'response_time_minutes' => 30, 'resolution_time_minutes' => 240],
            ['name' => 'Medium Priority SLA', 'applicable_to' => 'work_order', 'criticality' => 'medium', 'response_time_minutes' => 60, 'resolution_time_minutes' => 480],
            ['name' => 'Low Priority SLA', 'applicable_to' => 'work_order', 'criticality' => 'low', 'response_time_minutes' => 120, 'resolution_time_minutes' => 1440],
            ['name' => 'Critical Asset SLA', 'applicable_to' => 'asset', 'criticality' => 'critical', 'uptime_percentage_target' => 99, 'response_time_minutes' => 10, 'resolution_time_minutes' => 30],
        ];

        foreach ($slas as $sla) {
            SlaDefinition::create($sla);
        }
    }
}
