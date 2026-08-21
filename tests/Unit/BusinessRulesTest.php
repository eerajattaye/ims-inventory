<?php

use App\Enums\V1\InventoryTransferStatus;
use App\Enums\V1\InventoryWarehouseType;
use App\Enums\V1\UserType;
use App\Enums\V2\DisposalStatus;
use App\Models\User;
use App\Models\V1\InventoryStock;
use App\Models\V1\InventoryTransfer;
use App\Models\V1\InventoryWarehouse;
use App\Models\V1\ProcurementItem;
use App\Models\V1\SoftwareLicense;
use App\Models\V2\DisposalRequest;

test('user role helpers identify operational roles', function (): void {
    expect((new User(['type' => UserType::ADMIN]))->isAdmin())->toBeTrue()
        ->and((new User(['type' => UserType::MANAGER]))->isManager())->toBeTrue()
        ->and((new User(['type' => UserType::TECHNICIAN]))->isTechnician())->toBeTrue();
});

test('software license availability is derived from total and used seats', function (): void {
    $license = new SoftwareLicense(['total_seats' => 10, 'used_seats' => 4]);

    expect($license->available_seats)->toBe(6);
});

test('procurement item reports remaining quantity without going negative', function (): void {
    $item = new ProcurementItem(['quantity_ordered' => 10, 'quantity_received' => 7]);
    $overReceived = new ProcurementItem(['quantity_ordered' => 10, 'quantity_received' => 12]);

    expect($item->remaining_quantity)->toBe(3)
        ->and($item->received_percentage)->toBe(70.0)
        ->and($overReceived->remaining_quantity)->toBe(0);
});

test('inventory reservations reject non-positive quantities before touching storage', function (int $quantity): void {
    (new InventoryStock())->reserve($quantity);
})->with([0, -1])->throws(InvalidArgumentException::class);

test('inventory transfer helpers use enum-backed states', function (): void {
    $pending = new InventoryTransfer(['status' => InventoryTransferStatus::PENDING]);
    $approved = new InventoryTransfer(['status' => InventoryTransferStatus::APPROVED]);
    $completed = new InventoryTransfer(['status' => InventoryTransferStatus::COMPLETED]);

    expect($pending->isPending())->toBeTrue()
        ->and($pending->canBeApproved())->toBeTrue()
        ->and($approved->canBeReceived())->toBeTrue()
        ->and($completed->isCompleted())->toBeTrue();
});

test('warehouse shipping rules use enum-backed warehouse types', function (): void {
    $main = new InventoryWarehouse(['type' => InventoryWarehouseType::MAIN, 'is_active' => true]);
    $repair = new InventoryWarehouse(['type' => InventoryWarehouseType::REPAIR, 'is_active' => true]);
    $quarantine = new InventoryWarehouse(['type' => InventoryWarehouseType::QUARANTINE, 'is_active' => true]);

    expect($main->canReceiveStock())->toBeTrue()
        ->and($main->canShipStock())->toBeTrue()
        ->and($repair->canReceiveStock())->toBeFalse()
        ->and($quarantine->canShipStock())->toBeFalse()
        ->and($quarantine->isQuarantine())->toBeTrue();
});

test('disposal request helpers use enum-backed states', function (): void {
    expect((new DisposalRequest(['status' => DisposalStatus::PENDING]))->isPending())->toBeTrue()
        ->and((new DisposalRequest(['status' => DisposalStatus::APPROVED]))->isApproved())->toBeTrue()
        ->and((new DisposalRequest(['status' => DisposalStatus::COMPLETED]))->isCompleted())->toBeTrue();
});
