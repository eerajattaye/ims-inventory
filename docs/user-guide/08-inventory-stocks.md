# Inventory Stocks

Stock records track **quantity on hand**, **reserved**, and **available** for each asset type in each warehouse.

---

## Navigation

**Inventory Management → Stock**

---

## Stock Record Structure

Each stock record is unique per **Warehouse + Asset Type** combination.

| Field | Description |
|-------|-------------|
| **Warehouse** | Physical/logical storage |
| **Asset Type** | Type of asset (Server, Laptop, etc.) |
| **Quantity On Hand** | Physical count in warehouse |
| **Quantity Reserved** | Held for pending issues |
| **Quantity Available** | On Hand - Reserved |
| **Reorder Point** | Triggers low stock alert |
| **Reorder Quantity** | Suggested order amount |
| **Last Transaction** | Date of last movement |
| **Last Count Date** | Last physical verification |

---

## Stock List View

Columns:
- **Warehouse**, **Asset Type**, **On Hand**, **Reserved**, **Available**, **Reorder Point**, **Status** (OK/Low/Out), **Last Transaction**, **Actions**

### Status Badges
- `success` — Available > Reorder Point
- `warning` — Available ≤ Reorder Point
- `danger` — Available = 0

### Filters
- Warehouse
- Asset Type / Category
- Status (OK, Low, Out of Stock)
- Has Reorder Point
- Date Range (last transaction)

---

## Stock Actions

### Receive Stock
**From Stock List → "Receive" action:**

| Field | Required | Notes |
|-------|----------|-------|
| Quantity | Yes | Units received |
| Transaction Type | Yes | `receive` (from PO), `return`, `adjustment_add` |
| Reference | No | PO number, RMA, etc. |
| Notes | No | Reason, condition |
| Performed By | Auto | Current user |

> Creates **InventoryTransaction** + updates stock quantities.

### Issue Stock
**From Stock List → "Issue" action:**

| Field | Required | Notes |
|-------|----------|-------|
| Quantity | Yes | Units issued |
| Transaction Type | Yes | `issue` (asset creation, WO), `transfer`, `adjustment_subtract`, `write_off` |
| Destination | For transfer | Target warehouse |
| Reference | No | WO number, asset tag |
| Notes | No | Reason |

> Validates: **Available ≥ Quantity** (cannot issue reserved stock).

### Reserve Stock
**From Stock List → "Reserve" action:**

| Field | Required | Notes |
|-------|----------|-------|
| Quantity | Yes | Units to hold |
| Reference | No | WO, project, request ID |
| Expires At | No | Auto-release date |
| Notes | No | Purpose |

> Moves quantity from **Available → Reserved**. Creates `reservation` transaction.

### Release Reservation
**From Stock List → "Release Reservation" action:**
- Select reservation to release
- Quantity returned to **Available**
- Creates `reservation_release` transaction

### Adjust Stock
**From Stock List → "Adjust" action:**
- **Add** (`adjustment_add`) or **Subtract** (`adjustment_subtract`)
- Requires reason (cycle count correction, damage, etc.)
- Creates adjustment transaction

---

## Low Stock Management

### Reorder Point
- Set per stock record
- When **Available ≤ Reorder Point** → **Low Stock Alert** created
- Checked by daily job: `CheckReorderPoints`

### Low Stock Widget
Dashboard shows all items below reorder point across warehouses.

### Low Stock Alert
- **Severity**: `high` (if 0) / `medium` (if low)
- **Auto-resolves** when stock received above reorder point
- **Notification**: Sent to warehouse managers

---

## Stock Takes Integration

Stock records are the **basis for Stock Takes** (V2):

1. Stock Take created for Warehouse/Asset Type
2. **StockTakeItem** created for each stock record
3. Expected quantity = current **On Hand**
4. Physical count recorded → variance calculated
5. Approved variances → **InventoryTransaction** (adjustment)

---

## Reporting

### Stock Valuation
- **On Hand × Purchase Cost** (from AssetType or latest PO)
- Per warehouse, per category, total

### Turnover
- **Issues / Average On Hand** over period
- Identifies slow-moving vs fast-moving

### Aging
- Stock with no transactions > 90/180/365 days
- Candidates for disposal/transfer

---

## Bulk Operations

| Action | Use Case |
|--------|----------|
| Bulk Receive | Multiple POs received same day |
| Bulk Adjust | Post-cycle count corrections |
| Export | Valuation reports, audit |

---

## Best Practices

| Practice | Reason |
|----------|--------|
| Set reorder points on all critical items | Prevents stockouts |
| Use reservations for planned work | Prevents double-allocation |
| Adjust immediately after physical count | Maintains accuracy |
| Separate quarantine stock | Prevents issuing defective units |
| Regular cycle counts (not just annual) | Continuous accuracy |

---

## Related Resources

| Resource | Link |
|----------|------|
| Warehouses | [07-inventory-warehouses.md](07-inventory-warehouses.md) |
| Transactions | [09-inventory-transactions.md](09-inventory-transactions.md) |
| Stock Takes | [10-stock-takes.md](10-stock-takes.md) |
| Procurement | [11-procurement.md](11-procurement.md) |
| Asset Creation | [03-asset-management.md#creating-an-asset](03-asset-management.md#creating-an-asset) |

---

[SCREENSHOT: Stock list with status badges]
[SCREENSHOT: Receive Stock modal]
[SCREENSHOT: Issue Stock modal with transfer option]
[SCREENSHOT: Reserve Stock modal]
[SCREENSHOT: Low Stock Widget on dashboard]