<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\V1\AssetType;
use App\Models\V1\ProcurementItem;
use App\Models\V1\ProcurementOrder;
use App\Models\V1\Vendor;
use Illuminate\Database\Seeder;

class ProcurementOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendorDell = Vendor::where('code', 'DELL')->first();
        $procurementOfficer = User::where('email', 'procurement@example.com')->first();
        $serverType = AssetType::where('code', 'RACK-SRV')->first();

        $order = ProcurementOrder::create([
            'vendor_id' => $vendorDell->id,
            'requested_by' => $procurementOfficer?->id,
            'order_number' => 'PO-2024-001',
            'type' => 'purchase',
            'status' => 'ordered',
            'order_date' => '2024-05-01',
            'expected_delivery_date' => '2024-05-15',
            'subtotal' => 36000,
            'tax_amount' => 2880,
            'shipping_cost' => 500,
            'total_cost' => 39380,
        ]);

        ProcurementItem::create([
            'procurement_order_id' => $order->id,
            'asset_type_id' => $serverType->id,
            'quantity_ordered' => 3,
            'unit_cost' => 12000,
            'total_cost' => 36000,
            'status' => 'pending',
        ]);
    }
}
