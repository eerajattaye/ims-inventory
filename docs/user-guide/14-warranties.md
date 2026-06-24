# Warranties

Track warranty coverage, claims, and renewals for all assets.

---

## Navigation

**Inventory Management → Warranties**

---

## Warranty Types (4)

| Type | Description |
|------|-------------|
| `manufacturer` | Original OEM warranty |
| `extended` | Purchased extension |
| `third_party` | Third-party provider (e.g., CDW, Insight) |
| `in_house` | Internal maintenance coverage |

---

## Coverage Levels (4)

| Level | Description |
|-------|-------------|
| `full` | Parts + labor + on-site |
| `partial` | Parts + labor (limited scope) |
| `parts_only` | Parts replacement only |
| `labor_only` | Labor coverage only |

---

## Warranty Statuses

| Status | Description | Actions |
|--------|-------------|---------|
| `active` | Currently covered | Claim, Void |
| `expired` | Past end date | — |
| `voided` | Cancelled early | — |
| `claimed` | Claim filed | — |

---

## Creating a Warranty

**Click "Create Warranty" → Fill:**

### Basic Information
| Field | Required | Notes |
|-------|----------|-------|
| Asset | Yes | Links warranty to asset |
| Vendor | No | Warranty provider |
| Warranty Number | Yes | Provider's reference |
| Type | Yes | Manufacturer, Extended, etc. |
| Coverage Level | Yes | Full, Partial, etc. |
| Status | Auto | Starts `active` |

### Duration & Cost
| Field | Required | Notes |
|-------|----------|-------|
| Start Date | Yes | Coverage begins |
| End Date | Yes | Coverage ends |
| Duration (Months) | Auto | Calculated from dates |
| Cost | No | Warranty purchase cost |
| Auto Renew | No | Toggle for renewal reminders |

### Coverage Details
| Field | Type | Notes |
|-------|------|-------|
| Terms | Key-Value | Key=term, Value=details |
| Covered Components | Repeater | List of covered items |
| Exclusions | Repeater | List of excluded items |

### Claim History (Repeater)
| Field | Notes |
|-------|-------|
| Date | Claim date |
| Description | Issue description |
| Status | Approved, Rejected, Pending |

### Support Contact
| Field | Notes |
|-------|-------|
| Support Contact | Person name |
| Support Phone | Phone number |
| Support Email | Email address |

---

## Warranty List View

Columns:
- **Warranty Number**, **Asset**, **Type** (badge), **Coverage** (badge), **Status** (badge), **Start Date**, **End Date**, **Days Left**, **Auto Renew**, **Actions**

### Days Left Column
- `active` → Shows remaining days (color: danger ≤30, warning ≤90, success >90)
- Others → `N/A`

### Filters
- Type, Status, Coverage Level
- Asset, Vendor
- Expired / Expiring Soon (30 days)
- Auto Renew (yes/no)

---

## Managing Claims

### Mark as Claimed
**From List → "Mark Claimed" action:**

1. Enter claim description
2. Claim date (default: today)
3. Confirm → Status → `claimed`
4. Added to **Claim History** repeater

### Void Warranty
**From List → "Void" action (only `active`):**
1. Confirm → Status → `voided`
2. Reason logged in audit

---

## Renewal Management

### Auto Renew Toggle
- Enable on create/edit
- **Daily Job**: Checks expiring warranties (30/60/90 days)
- Creates **Alert** (`type: warranty_expiry`, `severity: medium`)

### Manual Renewal
1. Edit warranty → Extend `end_date`
2. `duration_months` recalculated
3. Add to Claim History: "Renewed"
4. Status stays `active`

### Bulk Extend
**List → Bulk Action → "Extend Expiry":**
1. Select new end date
2. Applies to all selected
3. Updates duration, adds history entry

---

## Warranty View Page

Tabs:
| Tab | Contents |
|-----|----------|
| **Overview** | Summary, days remaining, status |
| **Coverage Details** | Terms, components, exclusions |
| **Claim History** | All claims with status |
| **Support Contact** | Vendor contact info |

### Quick Summary (Sidebar)
- Days Remaining (badge, color-coded)
- Auto Renew status
- Cost

---

## Reporting

### Expiring Warranties
- Filter: `active` + `end_date ≤ 90 days`
- Export for procurement planning

### Warranty Cost Analysis
- Total cost by vendor, type, asset category
- Cost per asset per year

### Claim Rate
- Claims / Active warranties
- By type, vendor, asset type

---

## Related Resources

| Resource | Link |
|----------|------|
| Assets | [03-asset-management.md](03-asset-management.md) |
| Vendors | [18-administration.md#vendors](18-administration.md#vendors) |
| Alerts | [16-alerts-monitoring.md](16-alerts-monitoring.md) |
| Maintenance | [13-maintenance.md](13-maintenance.md) |

---

[SCREENSHOT: Warranty list with Days Left color coding]
[SCREENSHOT: Create Warranty form - Basic Info]
[SCREENSHOT: Create Warranty form - Coverage Details]
[SCREENSHOT: Mark Claimed modal]
[SCREENSHOT: Bulk Extend modal]
[SCREENSHOT: Warranty View - Overview tab with Quick Summary]