# Procurement Orders

Manage purchase, lease, and rental orders from vendors through the complete lifecycle.

---

## Navigation

**Operation → Procurement Orders**

---

## Order Types (3)

| Type       | Color   | Description                       |
|------------|---------|-----------------------------------|
| `purchase` | success | Buy outright, asset owned         |
| `lease`    | info    | Lease with term, return or buyout |
| `rental`   | warning | Short-term rental                 |

---

## Status Workflow

```
draft → submitted → approved → ordered → partially_received → received → closed
                    ↘ cancelled
```

| Status               | Description              | Actions Available     |
|----------------------|--------------------------|-----------------------|
| `draft`              | Creating, not submitted  | Edit, Submit, Delete  |
| `submitted`          | Awaiting approval        | Approve, Cancel       |
| `approved`           | Approved, ready to order | Mark Ordered, Cancel  |
| `ordered`            | Sent to vendor           | Receive Items, Cancel |
| `partially_received` | Some items received      | Receive Remaining     |
| `received`           | All items received       | Close                 |
| `closed`             | Complete, archived       | View only             |
| `cancelled`          | Cancelled at any stage   | View only             |

---

## Creating a Procurement Order

**Click "Create Procurement Order" → Fill:**

### Header
| Field         | Required | Notes                     |
|---------------|----------|---------------------------|
| Order Number  | Auto     | Format: PO-YYYY-NNNN      |
| Type          | Yes      | Purchase / Lease / Rental |
| Vendor        | Yes      | From System → Vendors     |
| Status        | Auto     | Starts as `draft`         |
| Order Date    | Yes      | Default: today            |
| Expected Date | No       | Estimated delivery        |
| Currency      | Auto     | From config               |
| Notes         | No       | Internal notes            |

### Line Items (Add Multiple)
| Field       | Required    | Notes                |
|-------------|-------------|----------------------|
| Asset Type  | Yes         | What's being ordered |
| Quantity    | Yes         | Units ordered        |
| Unit Cost   | Yes         | Per unit             |
| Total Cost  | Auto        | Quantity × Unit Cost |
| Description | No          | Specs, model details |
| Warehouse   | For receive | Default destination  |

---

## Order List View

Columns:
- **Order Number**, **Type** (badge), **Vendor**, **Status** (badge), **Order Date**, **Expected Date**, **Total Amount**, **Items Received/Total**, **Actions**

### Filters
- Type, Status, Vendor
- Date Range (order, expected)
- Amount Range

---

## Receiving Items

**From Order View → "Receive" action (when status = `ordered` or `partially_received`):**

### Per Line Item
| Field             | Required | Notes                  |
|-------------------|----------|------------------------|
| Quantity Received | Yes      | ≤ Remaining quantity   |
| Warehouse         | Yes      | Destination warehouse  |
| Condition         | No       | New, Refurbished, etc. |
| Notes             | No       | Damage, discrepancies  |
| Receive Date      | Auto     | Today                  |

### What Happens
1. **InventoryStock** created/updated in warehouse
2. **InventoryTransaction** created (`receive`)
3. Line item `received_quantity` updated
4. If all items received → Order status → `received`
5. If partial → Order status → `partially_received`
6. **StockAdjusted** event → Low stock check

---

## Partial Receipts

- Receive any quantity ≤ remaining
- Multiple receipts per line item
- Track each receipt date, quantity, warehouse
- Order stays `partially_received` until all lines complete

---

## Lease & Rental Specifics

### Lease
- **Lease End Date** tracked on header
- Assets created from lease receipt → `Ownership` = `leased`
- Lease expiry alerts (30/60/90 days)

### Rental
- **Rental Period** (start/end dates)
- Assets → `Ownership` = `rented`
- Return workflow via Asset Transfer/Disposal

---

## Vendor Management Integration

From **Vendor View → "Manage Procurement Orders"**:
- All orders for vendor
- Performance: on-time delivery, quality
- Contact info for follow-up

---

## Closing an Order

**When status = `received`:**
1. Click **Close**
2. Confirms all items received, invoiced
3. Status → `closed`
4. No further modifications

---

## Reporting

### Open Orders Report
- Status: `submitted`, `approved`, `ordered`, `partially_received`
- Aging: days since order date
- Vendor follow-up list

### Spend Analysis
- By vendor, type, category, period
- Budget vs. actual

### Receiving Performance
- On-time delivery rate
- Quantity accuracy (ordered vs. received)
- Quality issues

---

## Bulk Operations

| Action       | Use Case              |
|--------------|-----------------------|
| Bulk Submit  | Multiple drafts ready |
| Bulk Approve | Pre-approved vendors  |
| Export       | Spend reports, audit  |

---

## Related Resources

| Resource               | Link                                                         |
|------------------------|--------------------------------------------------------------|
| Vendors                | [18-administration.md#vendors](18-administration.md#vendors) |
| Inventory Stocks       | [08-inventory-stocks.md](08-inventory-stocks.md)             |
| Inventory Transactions | [09-inventory-transactions.md](09-inventory-transactions.md) |
| Assets                 | [03-asset-management.md](03-asset-management.md)             |
| Warehouses             | [07-inventory-warehouses.md](07-inventory-warehouses.md)     |

---

[SCREENSHOT: Procurement Order list with status badges]
[SCREENSHOT: Create Procurement Order form - Header]
[SCREENSHOT: Create Procurement Order form - Line Items]
[SCREENSHOT: Order View - Receive action per line item]
[SCREENSHOT: Receive modal with warehouse selection]
