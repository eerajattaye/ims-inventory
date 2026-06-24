# Maintenance Records

Maintenance Records document all maintenance activities on assets, creating a complete service history.

---

## Navigation

**Inventory Management → Maintenance Records**

---

## Maintenance Types (7)

| Type | Color | Description |
|------|-------|-------------|
| `preventive` | success | Scheduled routine (PM) |
| `corrective` | warning | Fix reported issue |
| `emergency` | danger | Urgent unplanned |
| `predictive` | info | Based on metrics/analysis |
| `inspection` | primary | Visual/functional check |
| `calibration` | purple | Precision calibration |
| `firmware_update` | gray | Software/firmware upgrade |

---

## Maintenance Status Workflow

```
scheduled → in_progress → completed
                ↘ deferred
                ↘ cancelled
```

| Status | Description |
|--------|-------------|
| `scheduled` | Planned, not started |
| `in_progress` | Active work |
| `completed` | Finished, documented |
| `deferred` | Postponed, rescheduled |
| `cancelled` | Not needed/cancelled |

---

## Creating a Maintenance Record

### From Work Order Completion (Auto)
When `maintenance` type Work Order completes → **MaintenanceRecord created automatically**.

### Manual Creation
**Click "Create Maintenance Record" → Fill:**

| Field | Required | Notes |
|-------|----------|-------|
| Asset | Yes | Asset being maintained |
| Type | Yes | From 7 types |
| Status | Auto | Starts `scheduled` |
| Scheduled Date | Yes | Planned date/time |
| Performed By | No | Technician (User) |
| Description | Yes | Work performed |
| Work Order | No | Link if from WO |
| Started At | Auto | When status → in_progress |
| Completed At | Auto | When status → completed |

### Parts Used (Add Multiple)
| Field | Required | Notes |
|-------|----------|-------|
| Inventory Stock | Yes | From InventoryStock |
| Quantity | Yes | Units used |
| Unit Cost | No | For cost tracking |
| Notes | No | Specific part details |

> Adding parts → Creates **InventoryTransaction** (`issue`)

---

## Maintenance List View

Columns:
- **Asset**, **Type** (badge), **Status** (badge), **Scheduled Date**, **Performed By**, **Work Order**, **Cost**, **Actions**

### Filters
- Asset, Type, Status
- Performed By
- Date Range (scheduled, started, completed)
- Has Work Order

---

## Scheduling & Due Maintenance

### Next Maintenance Date
- Set on **Asset** → `next_maintenance_date`
- Auto-calculated from `maintenance_interval_days` + `last_maintenance_date`
- Updated on each maintenance completion

### Maintenance Due Alerts
- **Daily Job**: Checks assets with `next_maintenance_date ≤ today + 7 days`
- Creates **Alert** (`type: maintenance_due`, `severity: medium`)
- **Dashboard Widget**: "Upcoming Maintenance (Next 7 days)"

### Upcoming Maintenance Widget
Shows assets due in next 7 days with:
- Asset tag, name
- Due date
- Days remaining (color-coded)

---

## Completing Maintenance

1. Open Maintenance Record
2. Click **Start** → Status → `in_progress`, `started_at` set
3. Perform work, add **Parts Used**, **Notes**, **Findings**
4. Click **Complete** → Status → `completed`, `completed_at` set
5. **Asset** `last_maintenance_date` updated
6. **Asset** `next_maintenance_date` recalculated

### Defer Maintenance
1. Click **Defer** → Status → `deferred`
2. Required: New scheduled date, reason
3. Original record kept, new one can be created

---

## Cost Tracking

| Cost Component | Source |
|----------------|--------|
| Parts | Sum of parts used (quantity × unit cost) |
| Labor | Hours × rate (if tracked) |
| External | Vendor invoice (manual entry) |
| **Total** | Calculated |

---

## Calibration Records

For `calibration` type:
- **Certificate Number** tracked
- **Calibration Standard** used
- **Next Calibration Date** auto-set
- **Tolerance/Pass-Fail** recorded

---

## Reporting

### Maintenance History per Asset
- Asset View → Maintenance tab
- Chronological list with types, dates, costs

### Preventive Maintenance Compliance
- Scheduled vs. completed PMs
- Overdue rate
- By asset category/type

### Cost Analysis
- Total maintenance cost by period
- By asset, type, category
- Parts vs. labor breakdown

### MTBF / MTTR
- **MTBF**: Mean Time Between Failures (corrective/emergency)
- **MTTR**: Mean Time To Repair

---

## Bulk Operations

| Action | Use Case |
|--------|----------|
| Bulk Schedule | Create recurring PMs |
| Bulk Complete | Shift-end completion |
| Export | Compliance audit |

---

## Related Resources

| Resource | Link |
|----------|------|
| Work Orders | [12-work-orders.md](12-work-orders.md) |
| Assets | [03-asset-management.md](03-asset-management.md) |
| Inventory Stocks | [08-inventory-stocks.md](08-inventory-stocks.md) |
| Alerts | [16-alerts-monitoring.md](16-alerts-monitoring.md) |

---

[SCREENSHOT: Maintenance Record list with type/status badges]
[SCREENSHOT: Create Maintenance Record form]
[SCREENSHOT: Parts Used section with inventory linkage]
[SCREENSHOT: Upcoming Maintenance Widget]
[SCREENSHOT: Asset View → Maintenance tab]