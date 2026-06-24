# Core Concepts Reference

This document provides a quick reference for all enumerated values used throughout the system. Understanding these concepts is essential for effective use of the IMS.

---

## Asset Statuses (27 States)

Assets progress through a defined lifecycle. Status changes are logged automatically.

| Status | Label | Color | Phase | Description |
|--------|-------|-------|-------|-------------|
| `draft` | Draft | gray | — | Initial creation, not yet ordered |
| `ordered` | Ordered | info | Procurement | Purchase order placed |
| `received` | Received | success | Receipt | Physically received, awaiting deployment |
| `in_storage` | In Storage | primary | — | Stored in warehouse, not deployed |
| `deployed` | Deployed | success | Deployment | Installed at location |
| `in_use` | In Use | success | Operation | Actively assigned and operational |
| `under_maintenance` | Under Maintenance | warning | Maintenance | Scheduled/active maintenance |
| `under_repair` | Under Repair | danger | Maintenance | Corrective repair in progress |
| `reserved` | Reserved | warning | — | Reserved for upcoming assignment |
| `disposed` | Disposed | gray | Disposal | Permanently removed |
| `pending_disposal` | Pending Disposal | warning | Disposal | Disposal requested, awaiting approval |
| `retired` | Retired | gray | Decommission | End of useful life |
| `lost` | Lost | danger | — | Asset cannot be located |
| `stolen` | Stolen | danger | — | Asset reported stolen |
| `in_transit` | In Transit | info | — | Moving between locations |

> **Auto-Phase Transition**: Changing status automatically updates the lifecycle phase based on the mapping below.

---

## Lifecycle Phases (8)

| Phase | Label | Trigger Status |
|-------|-------|----------------|
| `procurement` | Procurement | `ordered` |
| `receipt` | Receipt | `received` |
| `deployment` | Deployment | `deployed` |
| `operation` | Operation | `in_use` |
| `maintenance` | Maintenance | `under_maintenance` |
| `upgrade` | Upgrade | Manual |
| `decommission` | Decommission | `retired` |
| `disposal` | Disposal | `disposed`, `pending_disposal` |

---

## Assignment Types

| Type | Icon | Color | Use Case |
|------|------|-------|----------|
| `user` | phosphor-users | primary | Assign to individual person |
| `department` | phosphor-department | info | Assign to department/team |
| `location` | phosphor-location | success | Assign to physical location |
| `work_order` | phosphor-work-order | warning | Assign for specific work order |

> **Rule**: Asset must be `in_storage` to assign. Assignment changes status to `in_use`.

---

## Inventory Transaction Types (9)

| Type | Label | Color | Direction | Use Case |
|------|-------|-------|-----------|----------|
| `receive` | Receive | success | + | Stock incoming (PO, return) |
| `issue` | Issue | danger | – | Stock outgoing (asset creation, WO) |
| `transfer` | Transfer | info | ↔ | Warehouse-to-warehouse |
| `return` | Return | warning | + | Items returned to stock |
| `adjustment_add` | Add Adjustment | primary | + | Manual increase |
| `adjustment_subtract` | Subtract Adjustment | gray | – | Manual decrease |
| `write_off` | Write Off | gray | – | Disposal, loss, damage |
| `reservation` | Reservation | purple | Hold | Temporary hold |
| `reservation_release` | Release Reservation | purple | Release | Cancel hold |

---

## Alert Severities & Statuses

### Severity (5 levels)

| Severity | Color | Response Time |
|----------|-------|---------------|
| `critical` | danger | Immediate |
| `high` | warning | 1 hour |
| `medium` | info | 4 hours |
| `low` | success | 24 hours |
| `info` | secondary | Informational |

### Status Workflow

```
active → acknowledged → resolved
              ↘ dismissed
```

- **Active**: New alert, requires attention
- **Acknowledged**: Seen by responsible person
- **Resolved**: Underlying issue fixed
- **Dismissed**: Intentionally ignored (e.g., informational)

---

## Work Order Priorities (P1–P4)

| Priority | Impact | Urgency | Response SLA | Resolution SLA |
|----------|--------|---------|--------------|----------------|
| `P1` | Critical | High | 15 min | 2 hours |
| `P2` | High | High | 1 hour | 8 hours |
| `P3` | Medium | Medium | 4 hours | 24 hours |
| `P4` | Low | Low | 8 hours | 72 hours |

> SLA definitions are configurable in **System → SLA Definitions**.

---

## Maintenance Types (7)

| Type | Color | Description |
|------|-------|-------------|
| `preventive` | success | Scheduled routine maintenance |
| `corrective` | warning | Fix reported issue |
| `emergency` | danger | Urgent unplanned repair |
| `predictive` | info | Based on metric trends |
| `inspection` | primary | Visual/functional check |
| `calibration` | purple | Precision calibration |
| `firmware_update` | gray | Software/firmware upgrade |

---

## Warranty Types & Coverage

### Types (4)
| Type | Description |
|------|-------------|
| `manufacturer` | Original manufacturer warranty |
| `extended` | Purchased extension |
| `third_party` | Third-party provider |
| `in_house` | Internal maintenance coverage |

### Coverage Levels (4)
| Level | Description |
|-------|-------------|
| `full` | Parts + labor + on-site |
| `partial` | Parts + labor (limited) |
| `parts_only` | Parts replacement only |
| `labor_only` | Labor coverage only |

---

## Software License Types (8)

| Type | Description | Typical Use |
|------|-------------|-------------|
| `perpetual` | One-time purchase, indefinite use | Traditional software |
| `subscription` | Recurring payment, time-limited | SaaS, cloud services |
| `volume` | Bulk seats, single agreement | Enterprise apps |
| `site` | Unlimited at single location | Campus agreements |
| `enterprise` | Organization-wide | Platform licenses |
| `oem` | Bundled with hardware | Pre-installed software |
| `open_source` | Free/OSS license | Community software |
| `trial` | Time-limited evaluation | Proof of concept |

---

## Procurement Order Types (3)

| Type | Color | Description |
|------|-------|-------------|
| `purchase` | success | Buy outright |
| `lease` | info | Lease with term |
| `rental` | warning | Short-term rental |

---

## Vendor Tiers (3)

| Tier | Color | Benefits |
|------|-------|----------|
| `standard` | primary | Standard terms |
| `preferred` | info | Priority support, better pricing |
| `strategic` | warning | Partnership, co-planning |

---

## Location Types (8)

| Type | Color | Description |
|------|-------|-------------|
| `headquarters` | purple | Main office |
| `data_center` | danger | Server facility |
| `regional_office` | primary | Branch office |
| `cell_tower` | gray | Telecom tower |
| `exchange` | info | Network exchange |
| `warehouse` | warning | Storage facility |
| `customer_site` | success | Client premises |
| `pop` | gray | Point of Presence |

---

## Warehouse Types (5)

| Type | Color | Purpose |
|------|-------|---------|
| `main` | success | Primary storage |
| `satellite` | info | Regional distribution |
| `staging` | warning | Pre-deployment staging |
| `repair` | danger | Repair/refurbishment |
| `quarantine` | gray | Isolated/pending inspection |

---

## Dependency Types (10)

| Type | Description |
|------|-------------|
| `requires` | Asset requires another to function |
| `powered_by` | Asset receives power from another |
| `connected_to` | Network/physical connection |
| `upstream_of` | Data flows from this asset |
| `downstream_of` | Data flows to this asset |
| `clustered_with` | Part of HA cluster |
| `backed_up_by` | Has backup asset |
| `failover_for` | Failover target |
| `part_of` | Component of larger system |

---

## Status Color Legend

| Color | Meaning |
|-------|---------|
| `success` | Good/Complete/Active |
| `warning` | Attention needed/Pending |
| `danger` | Critical/Failed/Urgent |
| `info` | Informational/In Progress |
| `primary` | Standard/Default |
| `gray` | Inactive/Archived/Neutral |
| `purple` | Specialized/Calibration |

---

[SCREENSHOT: Asset status badge examples]
[SCREENSHOT: Alert severity badges]
[SCREENSHOT: Work order priority badges]