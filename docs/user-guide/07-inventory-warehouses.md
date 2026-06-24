# Inventory Warehouses

Warehouses are physical or logical storage locations for inventory stock. Each warehouse belongs to a location and has a type.

---

## Navigation

**Inventory Management → Warehouses**

---

## Warehouse Types (5)

| Type         | Color   | Purpose                     | Typical Use                          |
|--------------|---------|-----------------------------|--------------------------------------|
| `main`       | success | Primary storage             | Central warehouse                    |
| `satellite`  | info    | Regional distribution       | Branch office stock                  |
| `staging`    | warning | Pre-deployment staging      | New assets awaiting deployment       |
| `repair`     | danger  | Repair/refurbishment        | Assets under repair                  |
| `quarantine` | gray    | Isolated/pending inspection | New receipts, returns, suspect stock |

---

## Creating a Warehouse

**Click "Create Warehouse" → Fill:**

| Field | Required | Notes |
|-------|----------|-------|
| Name | Yes | Descriptive (e.g., "HQ Main Warehouse") |
| Type | Yes | Select from 5 types |
| Location | Yes | Physical location (System → Locations) |
| Code | Auto | Short code for references |
| Description | No | Notes, access instructions |
| Is Active | Yes | Toggle to enable/disable |
| Capacity | No | Max units (informational) |
| Manager | No | User responsible |

---

## Warehouse List View

Columns:
- **Name**, **Type** (badge), **Location**, **Code**, **Active** (toggle), **Stock Items** (count), **Total Quantity**, **Actions**

### Filters
- Type
- Location
- Active status
- Stock level (has stock / empty)

---

## Warehouse View Page

Tabs:
| Tab | Contents |
|-----|----------|
| **Overview** | Summary, capacity utilization |
| **Stock** | All InventoryStock records in this warehouse |
| **Transactions** | All InventoryTransactions for this warehouse |
| **Low Stock** | Items below reorder point |

---

## Stock in Warehouse

From **Warehouse View → Stock tab** or **Inventory Management → Stock** (filtered by warehouse):

### Stock Columns
- **Asset Type**, **Quantity On Hand**, **Quantity Reserved**, **Quantity Available**, **Reorder Point**, **Last Transaction**, **Actions**

### Stock Actions
- **Receive** — Add stock (from PO, return, adjustment)
- **Issue** — Remove stock (for asset creation, WO)
- **Reserve** — Hold stock temporarily
- **Release Reservation** — Cancel hold
- **Adjust** — Manual correction
- **Transfer Out** — Move to another warehouse

---

## Warehouse-to-Warehouse Transfers

### Two-Step Process

**Step 1: Issue from Source**
1. Source Warehouse → Stock → **Issue**
2. Select "Transfer" as transaction type
3. Enter destination warehouse
4. Confirm → Creates `transfer` transaction (outgoing)

**Step 2: Receive at Destination**
1. Destination Warehouse → Stock → **Receive**
2. Select "Transfer" as transaction type
3. Enter source warehouse
4. Confirm → Creates `transfer` transaction (incoming)

> **Note**: V2 Stock Take feature provides formal transfer workflow with tracking.

---

## Capacity & Utilization

### Metrics (if capacity set)
- **Utilization %** = (Total Quantity On Hand / Capacity) × 100
- **Available Capacity** = Capacity - Total Quantity On Hand

### Alerts
- **Capacity Warning** at 80% (configurable)
- **Capacity Critical** at 95%

---

## Default Warehouse per Location

Each location can have a **default warehouse** for:
- Procurement receipts
- Asset creation from stock
- Returns

Set in **Location → Edit → Default Warehouse**.

---

## Warehouse Hierarchy

Locations support hierarchy (parent/child). Warehouses inherit:
- Parent location's default warehouse (if none set)
- Regional reporting rollups

---

## Best Practices

| Practice | Reason |
|----------|--------|
| One `main` warehouse per major location | Centralized control |
| `staging` for new receipts | Inspection before main stock |
| `quarantine` for returns/defects | Prevents mixing with good stock |
| `repair` separate from main | Tracks repair pipeline |
| Regular cycle counts | Accuracy maintenance |

---

## Related Resources

| Resource | Link |
|----------|------|
| Inventory Stocks | [08-inventory-stocks.md](08-inventory-stocks.md) |
| Inventory Transactions | [09-inventory-transactions.md](09-inventory-transactions.md) |
| Stock Takes | [10-stock-takes.md](10-stock-takes.md) |
| Locations | [18-administration.md#locations](18-administration.md) |
| Procurement | [11-procurement.md](11-procurement.md) |

---

[SCREENSHOT: Warehouse list with type badges]
[SCREENSHOT: Create Warehouse form]
[SCREENSHOT: Warehouse View → Stock tab]
[SCREENSHOT: Issue/Receive modals for transfer]
