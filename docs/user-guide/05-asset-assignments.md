# Asset Assignments & Transfers

Assignments track **who/where an asset is currently deployed**. Transfers move assets between **physical locations**.

---

## Navigation

- **Asset Management → Asset Assignments** (all assignments)
- **Asset View → Assignments tab** (asset-specific)
- **Asset Management → Asset Transfers** (location transfers)

---

## Assignment Types (4)

| Type | Icon | Color | Assignable To |
|------|------|-------|---------------|
| `user` | phosphor-users | primary | Individual user |
| `department` | phosphor-department | info | Department/team |
| `location` | phosphor-location | success | Physical location |
| `work_order` | phosphor-work-order | warning | Specific work order |

---

## Assigning an Asset

### Prerequisites
- Asset status must be **`in_storage`** (not deployed, in use, maintenance, etc.)
- No active assignment exists

### Methods

#### From Asset List/View
1. Click **Assign** action
2. Select **Assignment Type**
3. Select **Assignable** (user/dept/location/WO)
4. Optional: Expected return date
5. Confirm

#### From Assignments List
1. Click **Create Assignment**
2. Select Asset (must be `in_storage`)
3. Select Type & Assignable
4. Confirm

### What Happens
- **AssetAssignment** record created (`is_active = true`)
- **Asset status** → `in_use`
- **Lifecycle phase** → `operation`
- **AssetLifecycleEvent** created (`assignment`)
- **AssetAssigned** event dispatched
- **Notification** sent to assignee (if user)

---

## Viewing Assignments

### Asset View → Assignments Tab
Shows:
- **Current Assignment** (if active) — assignee, type, assigned date, expected return
- **Assignment History** — all past assignments with dates, returned by, reason

### Assignments Resource List
Columns: Asset, Type, Assignee, Assigned Date, Expected Return, Actual Return, Status (Active/Returned), Actions

---

## Returning an Asset

### From Asset View
1. Click **Return** on active assignment
2. Optional: Return reason
3. Confirm

### From Assignments List
1. Click **Return** action on active row
2. Confirm

### What Happens
- **AssetAssignment** → `is_active = false`, `returned_at = now()`
- **Asset status** reverts:
  - If was `in_storage` before → `in_storage`
  - Otherwise → `in_storage` (default)
- **Lifecycle phase** → `operation` → `deployment` (if deployed) or `receipt`
- **AssetLifecycleEvent** created (`return`)
- **Notification** sent to previous assignee

> **Note**: Return reason is logged in lifecycle event data.

---

## Asset Transfers (Location-to-Location)

Transfers move assets **between physical locations** with approval workflow.

### Transfer Statuses

| Status | Color | Description |
|--------|-------|-------------|
| `pending` | warning | Awaiting approval |
| `approved` | info | Approved, not yet moved |
| `in_transit` | primary | Physically moving |
| `completed` | success | Received at destination |
| `cancelled` | danger | Cancelled |

### Requesting a Transfer

**From Asset View → "Request Transfer" action:**

1. Select **To Location**
2. Select **Transfer Method** (courier, internal, etc.)
3. Optional: Tracking number, notes
4. Submit → Creates **AssetTransfer** record (`pending`)

> **Approval**: Admins review in **Asset Transfers** resource.

### Approving a Transfer (Admin)

1. Go to **Asset Management → Asset Transfers**
2. Filter: `pending`
3. Click **Approve** → Status → `approved`
4. Optional: Assign courier, expected date

### Completing a Transfer

When asset arrives at destination:

1. Open transfer record
2. Click **Complete** → Status → `completed`
3. **Asset location** auto-updates to destination
4. **Lifecycle event** recorded (`transfer`)

### Cancelling a Transfer

- Click **Cancel** → Status → `cancelled`
- Asset location unchanged

---

## Transfer vs Assignment

| Aspect | Assignment | Transfer |
|--------|------------|----------|
| **Purpose** | Who uses/manages | Where physically located |
| **Types** | User, Dept, Location, WO | Location → Location |
| **Approval** | None (instant) | Required (admin) |
| **Status Change** | → `in_use` | Location field updates |
| **Return** | Explicit return action | Complete transfer action |
| **Use Case** | Daily operations | Relocation, office move |

---

## Bulk Assignment/Transfer

### Bulk Assign
1. Asset List → Select multiple `in_storage` assets
2. Bulk Action → **Assign**
3. Select Type & Assignable (same for all)
4. Confirm

### Bulk Transfer Request
1. Asset List → Select assets
2. Bulk Action → **Request Transfer**
3. Select Destination Location
4. Submit → Creates multiple transfer requests

---

## Assignment Validation Rules

| Rule | Enforcement |
|------|-------------|
| Asset must be `in_storage` | Blocked at UI & service layer |
| One active assignment per asset | Database unique constraint |
| Return before reassign | UI prevents new assignment |
| Work Order assignment auto-returns on WO complete | Listener: UpdateAssetAssignmentOnWorkOrderComplete |

---

## Reporting

### Current Assignments
- **Asset List** → Filter: "Assigned" / "Unassigned"
- **Assignments Resource** → Filter: Active only

### Assignment History
- **Asset View → Assignments tab** → Full timeline
- **Assignments Resource** → Filter by date range, type

### Transfer Tracking
- **Asset Transfers Resource** → Filter by status, location, date
- **Asset View → Transfers tab** → Asset-specific history

---

## Notifications

| Event | Recipient | Channel |
|-------|-----------|---------|
| Asset Assigned | Assignee (user) | Database, Email |
| Asset Returned | Previous assignee | Database |
| Transfer Requested | Admins | Database |
| Transfer Approved | Requester | Database |
| Transfer Completed | Requester, Admins | Database |

---

## Related Resources

| Resource | Link |
|----------|------|
| Asset Management | [03-asset-management.md](03-asset-management.md) |
| Asset Lifecycle | [06-asset-lifecycle.md](06-asset-lifecycle.md) |
| Work Orders | [12-work-orders.md](12-work-orders.md) |
| Locations | [18-administration.md#locations](18-administration.md) |

---

[SCREENSHOT: Assign Asset modal with type dropdown]
[SCREENSHOT: Asset Assignments tab - active + history]
[SCREENSHOT: Request Transfer modal]
[SCREENSHOT: Asset Transfers list with status filters]
[SCREENSHOT: Approve Transfer action]