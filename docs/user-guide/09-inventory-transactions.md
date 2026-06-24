# Inventory Transactions

Every stock movement creates an **InventoryTransaction** record for complete audit trail and traceability.

---

## Navigation

**Inventory Management → Transactions**

---

## Transaction Types (9)

| Type | Label | Color | Direction | Typical Source |
|------|-------|-------|-----------|----------------|
| `receive` | Receive | success | + | Procurement receipt, return |
| `issue` | Issue | danger | – | Asset creation, work order |
| `transfer` | Transfer | info | ↔ | Warehouse-to-warehouse |
| `return` | Return | warning | + | Customer return, loan return |
| `adjustment_add` | Add Adjustment | primary | + | Cycle count correction |
| `adjustment_subtract` | Subtract Adjustment | gray | – | Damage, loss, theft |
| `write_off` | Write Off | gray | – | Disposal, obsolescence |
| `reservation` | Reservation | purple | Hold | Planned work order |
| `reservation_release` | Release Reservation | purple | Release | Cancelled reservation |

---

## Transaction List View

Columns:
- **Date/Time**, **Type** (badge), **Warehouse**, **Asset Type**, **Quantity**, **From Warehouse**, **To Warehouse**, **Asset** (if linked), **Work Order** (if linked), **Performed By**, **Reference**, **Actions**

### Filters
- Transaction Type (multi-select)
- Warehouse (from/to)
- Asset Type
- Date Range
- Performed By
- Reference (search)
- Has Asset / Has Work Order

---

## Transaction Detail

Click **View** to see:
- All fields above
- **Related Records**: Stock record, Asset, Work Order, Procurement Order
- **Before/After Quantities** (on hand, reserved, available)
- **Notes & Metadata**

---

## Creating Transactions

Transactions are **typically created automatically** via:

| Action | Service | Transaction Type |
|--------|---------|------------------|
| Procurement Receive | `ProcurementOrderService::receiveItem()` | `receive` |
| Asset Creation | `AssetCreationService::createFromStock()` | `issue` |
| Stock Receive | `InventoryService::adjust()` | `receive` |
| Stock Issue | `InventoryService::adjust()` | `issue` |
| Stock Transfer | `InventoryService::adjust()` | `transfer` (2 records) |
| Stock Adjust | `InventoryService::adjust()` | `adjustment_add/subtract` |
| Stock Reserve | `InventoryService::adjust()` | `reservation` |
| Stock Release | `InventoryService::adjust()` | `reservation_release` |
| Stock Write-off | `InventoryService::adjust()` | `write_off` |
| Stock Return | `InventoryService::adjust()` | `return` |

### Manual Transaction (Rare)
**InventoryService::adjust()** can be called directly for edge cases.

---

## Transfer Transactions (Two Records)

Warehouse-to-warehouse creates **paired records**:

| Record | Type | Warehouse | Quantity | From/To |
|--------|------|-----------|----------|---------|
| Outgoing | `transfer` | Source | – | to = Destination |
| Incoming | `transfer` | Destination | + | from = Source |

Both share **reference_number** for reconciliation.

---

## Transaction Metadata

Each transaction stores context:

```json
{
  "reason": "Asset created from stock",
  "performed_by": 5,
  "reference_number": "AST-2026-0042",
  "asset_id": "uuid",
  "work_order_id": "uuid",
  "procurement_order_id": "uuid",
  "from_warehouse_id": "uuid",
  "to_warehouse_id": "uuid"
}
```

---

## Stock Quantity Impact

| Type | On Hand | Reserved | Available |
|------|---------|----------|-----------|
| `receive` | + | – | + |
| `issue` | – | – | – |
| `transfer` (out) | – | – | – |
| `transfer` (in) | + | – | + |
| `return` | + | – | + |
| `adjustment_add` | + | – | + |
| `adjustment_subtract` | – | – | – |
| `write_off` | – | – | – |
| `reservation` | – | + | – |
| `reservation_release` | – | – | + |

> **Available = On Hand - Reserved**

---

## Reconciliation & Audit

### Daily Reconciliation
- Sum of transactions = Current Stock quantities
- Run via: `InventoryService::reconcile()` (if implemented)

### Audit Queries
```sql
-- All transactions for an asset type in a warehouse
SELECT * FROM inventory_transactions 
WHERE warehouse_id = ? AND asset_type_id = ? 
ORDER BY created_at DESC;

-- Net movement in period
SELECT type, SUM(quantity) FROM inventory_transactions 
WHERE warehouse_id = ? AND created_at BETWEEN ? AND ?
GROUP BY type;
```

---

## Export & Reporting

### Export Options
- **Transactions Resource** → Bulk Action → Export
- Formats: CSV, Excel
- Date range filter applied

### Common Reports
1. **Daily Movement Summary** — Group by type, warehouse
2. **Asset Traceability** — Filter by asset_id
3. **Work Order Consumption** — Filter by work_order_id
4. **Procurement Receipts** — Filter by procurement_order_id, type=receive
5. **Adjustment Audit** — Filter type=adjustment_*

---

## Related Resources

| Resource | Link |
|----------|------|
| Inventory Stocks | [08-inventory-stocks.md](08-inventory-stocks.md) |
| Warehouses | [07-inventory-warehouses.md](07-inventory-warehouses.md) |
| Stock Takes | [10-stock-takes.md](10-stock-takes.md) |
| Procurement | [11-procurement.md](11-procurement.md) |
| Asset Creation | [03-asset-management.md#creating-an-asset](03-asset-management.md#creating-an-asset) |

---

[SCREENSHOT: Transaction list with type badges]
[SCREENSHOT: Transaction detail view with before/after quantities]
[SCREENSHOT: Transfer paired records]
[SCREENSHOT: Export modal with date range]