# Data Flow Documentation

## Overview
This document describes the data flow through the Inventory Management System (IMS), illustrating how data moves between components and services.

## Core Data Flows

### 1. Procurement Flow
```
User creates ProcurementOrder
    ↓
ProcurementOrderService::receiveItem()
    ↓
InventoryStock (firstOrCreate)
    ↓
InventoryService::adjust('receive')
    ↓
InventoryTransaction created
    ↓
Events: StockAdjusted, ReorderPointReached
    ↓
Listeners: SendLowStockAlert, SendStockAdjustmentNotification
```

**Key Models:**
- `ProcurementOrder` - Purchase orders from vendors
- `ProcurementItem` - Individual items in order
- `InventoryStock` - Stock levels per warehouse/asset type
- `InventoryTransaction` - Transaction history

**Services:**
- `ProcurementOrderService::receiveItem()` - Handles order receipt
- `InventoryService::adjust()` - Adjusts stock levels

### 2. Inventory Management Flow
```
User performs stock operation (issue/return/adjustment)
    ↓
InventoryService::adjust(type, quantity)
    ↓
Updates InventoryStock (quantity_on_hand, quantity_available)
    ↓
Creates InventoryTransaction
    ↓
Dispatches StockAdjusted event
    ↓
Listeners handle notifications and alerts
```

**Transaction Types:**
- `receive` - Stock incoming
- `issue` - Stock outgoing
- `adjustment_add` - Manual increase
- `adjustment_subtract` - Manual decrease
- `return` - Items returned
- `write_off` - Stock written off
- `reservation` - Stock reservation

### 3. Asset Lifecycle Flow
```
Asset created or status changed
    ↓
AssetLifecycleService::changeStatus()
    ↓
Updates Asset status
    ↓
Auto-updates lifecycle_phase based on status
    ↓
Creates AssetLifecycleEvent
    ↓
Dispatches AssetStatusChanged event
    ↓
Listeners: UpdateAssetLifecyclePhase, LogAssetStatusChange
```

**Status → Phase Mapping:**
- `ordered` → `procurement`
- `received` → `receipt`
- `deployed` → `deployment`
- `in_use` → `operation`
- `under_maintenance` → `maintenance`
- `retired` → `decommission`
- `disposed` → `disposal`

### 4. Assignment Flow
```
User assigns asset
    ↓
AssignmentService::assign(asset, type, assignableId)
    ↓
Validates asset status (must be in_storage)
    ↓
Creates AssetAssignment
    ↓
Updates Asset status to in_use
    ↓
AssetLifecycleService::logAssignment()
    ↓
Dispatches AssetAssigned event
    ↓
Listeners: SendAssetAssignedNotification
```

**Assignment Types:**
- `user` - Assign to individual user
- `department` - Assign to department
- `location` - Assign to location
- `work_order` - Assign for work order

### 5. Work Order Flow
```
User creates WorkOrder
    ↓
WorkOrder status changes
    ↓
Model boot: checks for completion
    ↓
If completed → MaintenanceRecord created
    ↓
Dispatches WorkOrderCompleted event
    ↓
Listeners: UpdateAssetAssignmentOnWorkOrderComplete
```

**Work Order Types:**
- `maintenance` - Preventive/corrective maintenance
- `installation` - Asset installation
- `decommission` - Asset removal
- `upgrade` - System upgrades

### 6. License Management Flow
```
SoftwareLicense created
    ↓
LicenseAllocation created for users/departments
    ↓
Monitor seat usage
    ↓
If seats low → LicenseLowSeats event
    ↓
Listeners: NotifyLicenseLowSeats
```

### 7. Alert & Notification Flow
```
System condition detected (low stock, warranty expiry, SLA breach)
    ↓
Event dispatched (ReorderPointReached, WarrantyExpired, SlaBreached)
    ↓
AlertService creates Alert record
    ↓
NotificationService sends notifications
    ↓
Notifications sent to: Database, Slack, Email
```

## Event-Driven Architecture

### Events
- `AssetAssigned` - Asset assigned to user/department/location
- `AssetStatusChanged` - Asset status modified
- `LicenseLowSeats` - License seats running low
- `MaintenanceDue` - Maintenance scheduled/due
- `ReorderPointReached` - Stock below reorder point
- `SlaBreached` - SLA deadline missed
- `StockAdjusted` - Inventory stock changed
- `WarrantyExpired` - Warranty period ended
- `WorkOrderCompleted` - Work order finished

### Listeners
- `LogAssetStatusChange` - Logs status changes
- `NotifyLicenseLowSeats` - Notifies about low license seats
- `NotifyMaintenanceDue` - Notifies about maintenance due
- `NotifyWarrantyExpired` - Notifies about warranty expiry
- `SendAssetAssignedNotification` - Sends assignment notifications
- `SendLowStockAlert` - Sends low stock alerts
- `SendSlaBreachNotification` - Sends SLA breach notifications
- `SendStockAdjustmentNotification` - Sends stock change notifications
- `UpdateAssetAssignmentOnWorkOrderComplete` - Updates assignments after work order
- `UpdateAssetLifecyclePhase` - Auto-updates lifecycle phases

## Service Layer

### Core Services
- `InventoryService` - Stock adjustments and transactions
- `AssetLifecycleService` - Asset lifecycle management
- `AssignmentService` - Asset assignment/return logic
- `ProcurementOrderService` - Order receipt processing
- `MaintenanceService` - Maintenance scheduling
- `LicenseService` - License allocation management
- `DepreciationService` - Asset depreciation calculations
- `AlertService` - Alert creation and management
- `NotificationService` - Notification delivery
- `SLAMonitorService` - SLA compliance monitoring
- `WarrantyService` - Warranty tracking

## Database Relationships

### Asset Relationships
```
Asset
├── assetType (AssetType)
├── category (AssetCategory)
├── location (Location)
├── rack (Rack)
├── assignedUser (User)
├── assignedDepartment (Department)
├── vendor (Vendor)
├── parentAsset (Asset - self-referencing)
├── children (Asset - self-referencing)
├── depreciationSchedule (DepreciationSchedule)
├── metrics (HasMany AssetMetric)
├── networkPorts (HasMany NetworkPort)
├── components (HasMany AssetComponent)
├── accessories (HasMany AssetAccessory)
├── warranties (HasMany Warranty)
├── maintenanceRecords (HasMany MaintenanceRecord)
├── alerts (HasMany Alert)
├── workOrders (HasMany WorkOrder)
├── lifecycleEvents (HasMany AssetLifecycleEvent)
├── tags (MorphToMany Tag)
├── assignments (HasMany AssetAssignment)
└── dependencies (HasMany AssetDependency)
```

### Inventory Relationships
```
InventoryStock
├── warehouse (InventoryWarehouse)
├── assetType (AssetType)
└── transactions (HasMany InventoryTransaction)

InventoryTransaction
├── warehouse (InventoryWarehouse)
├── assetType (AssetType)
├── fromWarehouse (InventoryWarehouse)
├── toWarehouse (InventoryWarehouse)
├── asset (Asset)
├── workOrder (WorkOrder)
└── performedByUser (User)
```

## Filament Resource Organization

### Core Resources
- `AssetCategories` - Asset categorization
- `AssetTypes` - Asset type definitions
- `Assets` - Main asset management
- `Departments` - Department management
- `Locations` - Physical locations
- `SoftwareLicenses` - License management
- `Vendors` - Vendor management
- `WorkOrders` - Work order management

### Inventory Resources
- `InventoryStocks` - Stock level management
- `InventoryTransactions` - Transaction history
- `InventoryWarehouses` - Warehouse management
- `ProcurementOrders` - Purchase order management

### Maintenance Resources
- Maintenance-related resources

### Dependency Resources
- Asset dependency management

### System Resources
- System configuration and settings

## Audit Trail

All models using `HasAuditLog` trait automatically track:
- Created by/at
- Updated by/at
- Deleted by/at (if soft deleted)

Additional audit logging via:
- `AuditLog` model for specific operations
- `AssetLifecycleEvent` for asset changes
- `InventoryTransaction` for inventory changes
- Activity logging via spatie/laravel-activitylog
