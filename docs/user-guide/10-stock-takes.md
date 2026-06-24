# Stock Takes (V2)

Stock Takes provide formal **physical inventory counting** with variance analysis, approval workflow, and automatic stock adjustment.

---

## Navigation

**Inventory Management → Stock Takes** (if resource exists) or via **Warehouse → Stock → "Start Stock Take"**

> **Note**: This is a V2 feature. Full Filament resource may be in development.

---

## Stock Take Types

| Type | Description | Scope |
|------|-------------|-------|
| `full` | Complete wall-to-wall count | All stock in warehouse(s) |
| `cycle` | Partial count (subset) | Specific asset types, locations |
| `spot` | Ad-hoc single item | One asset type in one warehouse |

---

## Stock Take Status Workflow

```
planned → in_progress → completed
                ↘ cancelled
```

| Status | Description |
|--------|-------------|
| `planned` | Created, not started |
| `in_progress` | Counting underway |
| `completed` | All items counted, approved, adjusted |
| `cancelled` | Abandoned |

---

## Item Status Workflow

```
pending → counted → approved → adjusted
                ↘ rejected
```

| Status | Description |
|--------|-------------|
| `pending` | Awaiting physical count |
| `counted` | Quantity recorded, awaiting approval |
| `approved` | Variance accepted, ready for adjustment |
| `rejected` | Variance disputed, recount needed |
| `adjusted` | Stock updated via InventoryTransaction |

---

## Creating a Stock Take

1. **Select Warehouse** (or multiple)
2. **Select Asset Types** (or all)
3. **Choose Type**: Full / Cycle / Spot
4. **Set Name** (e.g., "Q2 2026 Full Count - HQ Warehouse")
5. **Optional**: Assigned counter, deadline
6. **Create** → Generates **StockTakeItem** for each matching stock record

### Auto-Generated Items
For each `InventoryStock` matching scope:
- `expected_quantity` = current `quantity_on_hand`
- `status` = `pending`
- `variance` = 0 (calculated after count)

---

## Conducting the Count

### Recording Counts
1. Open Stock Take → **Items tab**
2. Filter: `pending`
3. Click **Count** on item
4. Enter **Counted Quantity**
5. Optional: Notes (condition, location discrepancy)
6. Save → Status → `counted`, variance calculated

### Variance Calculation
```
variance = counted_quantity - expected_quantity
```

| Variance | Action |
|----------|--------|
| 0 | Auto-approve eligible |
| ≤ Threshold (default 5) | Auto-approve eligible |
| > Threshold | Requires manual approval |

---

## Approval Workflow

### Auto-Approve
**Action: "Auto-Approve Items"** (button on Stock Take view)
- Approves all `counted` items with `|variance| ≤ threshold`
- Sets status → `approved`
- Records approver, timestamp, note: "Auto-approved (variance within threshold)"

### Manual Approve
1. Filter: `counted` (not auto-approved)
2. Review variance, notes
3. Click **Approve** → Status → `approved`
4. Optional: Add approval notes

### Reject
1. Click **Reject** → Status → `rejected`
2. **Required**: Rejection reason
3. Item returns to `pending` for recount

---

## Applying Adjustments

**After all items `approved`:**

1. Click **Complete Stock Take**
2. System validates: all items must be `approved`
3. For each item with `variance ≠ 0`:
   - Creates **InventoryTransaction** (`adjustment_add` or `adjustment_subtract`)
   - Updates `InventoryStock` quantities
   - Links transaction to Stock Take reference
4. Stock Take status → `completed`
5. `completed_at` timestamp set

### Adjustment Details
| Variance | Transaction Type | Stock Impact |
|----------|------------------|--------------|
| Positive | `adjustment_add` | On Hand + |
| Negative | `adjustment_subtract` | On Hand – |

---

## Reporting

### Stock Take Summary
- Total items, counted, approved, adjusted
- Total variance (units & value)
- Accuracy rate = (items with 0 variance / total) × 100

### Variance Report
- Itemized list with expected, counted, variance
- Filter by: variance > threshold, negative/positive

### Counter Accuracy
- Variance by counter (if multiple counters)
- Tracks count reliability over time

---

## Best Practices

| Practice | Reason |
|----------|--------|
| Schedule regular cycle counts | Continuous accuracy vs. annual disruption |
| Use auto-approve for low-value items | Reduces manual effort |
| Set threshold by asset value | High-value = lower threshold |
| Assign dedicated counters | Accountability |
| Complete within single shift | Prevents movement during count |
| Freeze warehouse during full count | Ensures accuracy |

---

## Permissions

| Role | Permissions |
|------|-------------|
| **Counter** | Record counts, view assigned stock takes |
| **Approver** | Approve/reject, auto-apply |
| **Manager** | Create stock takes, complete, view reports |
| **Admin** | All permissions, cancel |

---

## Integration Points

| Feature | Integration |
|---------|-------------|
| **InventoryStock** | Source of expected quantities |
| **InventoryTransaction** | Created for adjustments |
| **Alerts** | Low stock alerts re-evaluated post-adjustment |
| **Audit Log** | All actions logged |
| **Notifications** | Count assigned, approval needed, completed |

---

## Related Resources

| Resource | Link |
|----------|------|
| Inventory Stocks | [08-inventory-stocks.md](08-inventory-stocks.md) |
| Inventory Transactions | [09-inventory-transactions.md](09-inventory-transactions.md) |
| Warehouses | [07-inventory-warehouses.md](07-inventory-warehouses.md) |

---

[SCREENSHOT: Stock Take list with status badges]
[SCREENSHOT: Stock Take view - Items tab with count actions]
[SCREENSHOT: Record Count modal]
[SCREENSHOT: Auto-Approve button and threshold setting]
[SCREENSHOT: Complete Stock Take confirmation]
[SCREENSHOT: Variance report]