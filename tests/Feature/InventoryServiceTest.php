<?php

use App\Events\V1\ReorderPointReached;
use App\Events\V1\StockAdjusted;
use App\Models\V1\InventoryStock;
use App\Models\V1\InventoryTransaction;
use App\Services\V1\InventoryService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;

beforeEach(function (): void {
    Schema::dropIfExists('inventory_transactions');
    Schema::dropIfExists('inventory_stocks');

    Schema::create('inventory_stocks', function (Blueprint $table): void {
        $table->uuid('id')->primary();
        $table->uuid('warehouse_id');
        $table->uuid('asset_type_id');
        $table->integer('quantity_on_hand')->default(0);
        $table->integer('quantity_reserved')->default(0);
        $table->integer('quantity_available')->default(0);
        $table->integer('reorder_point')->default(0);
        $table->integer('reorder_quantity')->default(0);
        $table->integer('max_stock_level')->nullable();
        $table->decimal('unit_cost', 15, 2)->nullable();
        $table->timestamp('reservation_expires_at')->nullable();
        $table->json('metadata')->nullable();
        $table->timestamps();
        $table->unique(['warehouse_id', 'asset_type_id']);
    });

    Schema::create('inventory_transactions', function (Blueprint $table): void {
        $table->uuid('id')->primary();
        $table->uuid('warehouse_id');
        $table->uuid('asset_type_id');
        $table->string('transaction_type');
        $table->integer('quantity');
        $table->integer('quantity_before');
        $table->integer('quantity_after');
        $table->uuid('from_warehouse_id')->nullable();
        $table->uuid('to_warehouse_id')->nullable();
        $table->uuid('asset_id')->nullable();
        $table->uuid('work_order_id')->nullable();
        $table->uuid('procurement_order_id')->nullable();
        $table->uuid('transfer_id')->nullable();
        $table->string('reference_number')->nullable();
        $table->text('reason')->nullable();
        $table->json('transaction_data')->nullable();
        $table->uuid('performed_by')->nullable();
        $table->timestamp('transaction_at');
        $table->timestamps();
    });

    Event::fake();
});

afterEach(function (): void {
    Schema::dropIfExists('inventory_transactions');
    Schema::dropIfExists('inventory_stocks');
});

function makeInventoryStock(array $overrides = []): InventoryStock
{
    return InventoryStock::create(array_merge([
        'warehouse_id' => fake()->uuid(),
        'asset_type_id' => fake()->uuid(),
        'quantity_on_hand' => 10,
        'quantity_reserved' => 2,
        'quantity_available' => 8,
        'reorder_point' => 3,
        'reorder_quantity' => 5,
    ], $overrides));
}

test('receiving inventory updates stock and creates a matching ledger entry', function (): void {
    $stock = makeInventoryStock();

    $transaction = InventoryService::adjust($stock, 'receive', 5, ['reason' => 'Delivery']);

    expect($stock->fresh()->quantity_on_hand)->toBe(15)
        ->and($stock->fresh()->quantity_reserved)->toBe(2)
        ->and($stock->fresh()->quantity_available)->toBe(13)
        ->and($transaction->quantity_before)->toBe(10)
        ->and($transaction->quantity_after)->toBe(15)
        ->and($transaction->transaction_type->value)->toBe('receive')
        ->and(InventoryTransaction::count())->toBe(1);

    Event::assertDispatched(StockAdjusted::class);
});

test('issuing reserved inventory cannot consume unavailable units', function (): void {
    $stock = makeInventoryStock();

    expect(fn() => InventoryService::adjust($stock, 'issue', 9))
        ->toThrow(RuntimeException::class, 'Insufficient available stock');

    expect($stock->fresh()->quantity_on_hand)->toBe(10)
        ->and(InventoryTransaction::count())->toBe(0);
});

test('reservation and release preserve on-hand quantity', function (): void {
    $stock = makeInventoryStock(['quantity_reserved' => 0, 'quantity_available' => 10]);

    $stock->reserve(4, 24);
    $reserved = $stock->fresh();

    expect($reserved->quantity_on_hand)->toBe(10)
        ->and($reserved->quantity_reserved)->toBe(4)
        ->and($reserved->quantity_available)->toBe(6)
        ->and($reserved->reservation_expires_at)->not->toBeNull();

    $reserved->releaseReservation(3);

    expect($reserved->fresh()->quantity_on_hand)->toBe(10)
        ->and($reserved->fresh()->quantity_reserved)->toBe(1)
        ->and($reserved->fresh()->quantity_available)->toBe(9);
});

test('unsupported transaction types do not alter inventory', function (): void {
    $stock = makeInventoryStock();

    expect(fn() => InventoryService::adjust($stock, 'unknown', 1))
        ->toThrow(Exception::class, 'Unsupported inventory transaction type');

    expect($stock->fresh()->quantity_on_hand)->toBe(10)
        ->and(InventoryTransaction::count())->toBe(0);
});
