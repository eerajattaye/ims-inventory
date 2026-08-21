<?php

use App\Events\V1\AssetAssigned;
use App\Events\V1\AssetStatusChanged;
use App\Events\V1\ReorderPointReached;
use App\Events\V1\SlaBreached;
use App\Events\V1\StockAdjusted;
use App\Events\V1\WarrantyExpired;
use App\Events\V1\WorkOrderCompleted;
use App\Models\User;
use App\Models\V1\AssetType;
use App\Models\V1\InventoryStock;
use App\Models\V1\InventoryWarehouse;
use App\Notifications\LowStockNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Events\Dispatcher;

it('registers each domain event listener only once', function (): void {
    $dispatcher = app(Dispatcher::class);

    foreach ([
        AssetAssigned::class,
        ReorderPointReached::class,
        SlaBreached::class,
        StockAdjusted::class,
        WarrantyExpired::class,
        WorkOrderCompleted::class,
    ] as $event) {
        expect($dispatcher->getListeners($event))->toHaveCount(1, "Duplicate listener registered for {$event}");
    }

    expect($dispatcher->getListeners(AssetStatusChanged::class))->toHaveCount(2);
});

it('builds a queued low stock database warning with useful context', function (): void {
    $stock = new InventoryStock([
        'quantity_available' => 3,
        'reorder_point' => 5,
    ]);
    $stock->setRelation('assetType', new AssetType(['name' => 'Laptop']));
    $stock->setRelation('warehouse', new InventoryWarehouse(['name' => 'Main Warehouse']));

    $notification = new LowStockNotification($stock);
    $message = $notification->toDatabase(new User);

    expect($notification)->toBeInstanceOf(ShouldQueue::class)
        ->and($message['title'])->toBe('Low Stock Alert')
        ->and($message['status'])->toBe('warning')
        ->and($message['body'])->toContain('3 available')
        ->and($message['body'])->toContain('reorder point: 5');
});
