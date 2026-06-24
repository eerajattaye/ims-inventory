# Architecture Overview

Technical architecture documentation for developers extending the IMS.

---

## High-Level Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                        Filament Admin Panel                      │
│  ┌─────────────┐ ┌─────────────┐ ┌─────────────┐ ┌───────────┐ │
│  │  Resources  │ │   Pages     │ │  Widgets    │ │  Actions  │ │
│  └──────┬──────┘ └──────┬──────┘ └──────┬──────┘ └─────┬────┘ │
└─────────┼───────────────┼───────────────┼─────────────┼──────┘
          │               │               │             │
          ▼               ▼               ▼             ▼
┌─────────────────────────────────────────────────────────────────┐
│                        Service Layer                             │
│  ┌────────────┐ ┌────────────┐ ┌────────────┐ ┌────────────┐  │
│  │InventorySvc│ │AssetLifecycle│ │AssignmentSvc│ │ProcurementSvc│ │
│  └──────┬─────┘ └──────┬─────┘ └──────┬─────┘ └──────┬─────┘  │
└─────────┼──────────────┼──────────────┼─────────────┼────────┘
          │              │              │             │
          ▼              ▼              ▼             ▼
┌─────────────────────────────────────────────────────────────────┐
│                        Models & Events                           │
│  ┌────────────┐ ┌────────────┐ ┌────────────┐ ┌────────────┐  │
│  │   Models   │ │   Events   │ │  Listeners │ │   DTOs     │  │
│  └────────────┘ └────────────┘ └────────────┘ └────────────┘  │
└─────────────────────────────────────────────────────────────────┘
```

---

## Design Patterns

### 1. Service Layer Pattern

Business logic encapsulated in service classes (`app/Services/`):

```php
// app/Services/V1/InventoryService.php
class InventoryService
{
    public static function adjust(InventoryStock $stock, string $type, int $quantity, array $meta = []): InventoryTransaction
    {
        // All stock adjustments go through here
        // Creates transaction, updates stock, dispatches events
    }
}
```

**Benefits:**
- Single source of truth for operations
- Testable in isolation
- Reusable across controllers, jobs, commands

### 2. Event-Driven Architecture

Decoupled components via Laravel Events:

```php
// Event
class StockAdjusted
{
    public function __construct(
        public InventoryStock $stock,
        public string $type,
        public int $quantity,
    ) {}
}

// Listener
class SendLowStockAlert
{
    public function handle(StockAdjusted $event): void
    {
        if ($event->stock->available <= $event->stock->reorder_point) {
            AlertService::createLowStock($event->stock);
        }
    }
}

// Dispatch
StockAdjusted::dispatch($stock, $type, $quantity);
```

**Event Flow:**
```
Service → Event → Listener(s) → Side Effects (notifications, logs, alerts)
```

### 3. DTO Pattern

Structured data transfer between layers:

```php
// app/DTOs/AssetLifecycleEventDTO.php
class AssetLifecycleEventDTO
{
    public function __construct(
        public Asset $asset,
        public string $eventType,
        public ?AssetStatus $fromStatus = null,
        public ?AssetStatus $toStatus = null,
        // ...
    ) {}

    public static function make(...): self { ... }
    public function toArray(): array { ... }
}
```

**Usage:**
```php
AssetLifecycleService::recordEvent(
    AssetLifecycleEventDTO::forStatusChange($asset, $newStatus, $description)
);
```

### 4. Repository Pattern (Eloquent Models)

Models act as repositories with query scopes:

```php
// app/Models/V1/Asset.php
class Asset extends BaseModel
{
    public function scopeActive($query) { ... }
    public function scopeDeployed($query) { ... }
    public function scopeDueForMaintenance($query) { ... }
}

// Usage
Asset::active()->deployed()->dueForMaintenance()->get();
```

---

## Directory Structure

```
app/
├── Console/           # Artisan commands
├── DTOs/              # Data Transfer Objects
├── Enums/             # Type-safe enumerations (40+)
├── Events/            # Event definitions (9)
├── Filament/          # Admin panel
│   ├── Resources/     # 191 resource files
│   ├── Widgets/       # Dashboard widgets
│   └── Pages/         # Custom pages
├── Http/              # Controllers, middleware
├── Jobs/              # Queued jobs (4)
├── Listeners/         # Event listeners (10)
├── Livewire/          # Livewire components
├── Models/            # Eloquent models (32)
│   ├── BaseModel.php  # Base with UUIDs, soft deletes
│   └── V1/            # Versioned models
├── Notifications/     # Notification classes
├── Providers/         # Service providers
├── Services/          # Business logic (15)
│   ├── V1/            # Core services
│   └── V2/            # New features (StockTake, Disposal)
└── Traits/            # Reusable traits (4)
```

---

## Key Components

### BaseModel

```php
// app/Models/BaseModel.php
class BaseModel extends Model
{
    use HasUuids, SoftDeletes;
    protected $guarded = [];
}
```

All models inherit:
- UUID primary keys
- Soft deletes
- No mass assignment restrictions (use `$fillable` in children)

### Traits

| Trait | Purpose | Used By |
|-------|---------|---------|
| `HasAuditLog` | Auto audit trail | Most models |
| `HasLifecycleEvents` | MorphMany lifecycle events | Asset |
| `HasMaintenanceSchedule` | Auto next maintenance date | Asset |
| `HasTags` | MorphToMany tagging | Asset, WorkOrder, Vendor |

---

## Data Flow Examples

### Asset Creation from Stock

```
1. AssetCreationService::createFromStock($data, $warehouseId)
2.   → InventoryService::adjust($stock, 'issue', 1, [...])
3.     → InventoryStock::decrement('quantity_on_hand')
4.     → InventoryTransaction::create([...])
5.     → StockAdjusted::dispatch($stock, 'issue', 1)
6.       → SendLowStockAlert (listener)
7.       → SendStockAdjustmentNotification (listener)
8.   → Asset::create($data)
9.     → AssetLifecycleService::recordEvent(DTO)
```

### Procurement Receipt

```
1. ProcurementOrderService::receiveItem($item, $qty, $warehouse)
2.   → InventoryStock::firstOrCreate([...])
3.   → InventoryService::adjust($stock, 'receive', $qty, [...])
4.   → ProcurementItem::increment('received_quantity')
5.   → Check if all items received → Update PO status
```

---

## Versioning Strategy

### V1 (Stable)
- Core asset management
- Inventory, procurement, work orders
- Maintenance, warranties, licenses

### V2 (New Features)
- Stock Takes (`app/Services/V2/StockTakeService.php`)
- Asset Disposal (`app/Services/V2/AssetDisposalService.php`)

### Adding V3
1. Create `app/Services/V3/`
2. Create `app/Models/V3/`
3. Create `app/Enums/V3/`
4. Update `AdminPanelProvider` resource discovery

---

## Database Conventions

### Naming
- Tables: `snake_case`, plural (`inventory_stocks`)
- Columns: `snake_case` (`quantity_on_hand`)
- Foreign keys: `{table}_id` (`warehouse_id`)
- Pivots: `{model1}_{model2}` (`asset_tag`)

### Common Columns
```php
// All tables
$id (UUID)
$created_at
$updated_at
$deleted_at (soft deletes)

// Audit (HasAuditLog)
$created_by
$updated_by
$deleted_by
```

---

## Testing Architecture

```
tests/
├── Unit/
│   ├── Services/      # Service logic
│   ├── Models/        # Scopes, accessors
│   └── Enums/         # Enum methods
├── Feature/
│   ├── Filament/      # Resource testing
│   ├── Jobs/          # Job execution
│   └── Events/        # Event→Listener
└── Pest.php           # Configuration
```

---

## Related Resources

| Resource | Link |
|----------|------|
| Adding Resources | [02-adding-resources.md](02-adding-resources.md) |
| Enums & Traits | [03-enums-traits.md](03-enums-traits.md) |
| Services & Events | [04-services-events.md](04-services-events.md) |
| Testing | [05-testing.md](05-testing.md) |
| API Reference | [06-api-reference.md](06-api-reference.md) |