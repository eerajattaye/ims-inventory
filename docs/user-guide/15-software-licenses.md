# Software Licenses

Manage software license pools, seat allocations, and compliance tracking.

---

## Navigation

**Software & Licenses → Licenses**

---

## License Types (8)

| Type           | Description                       | Typical Model       |
|----------------|-----------------------------------|---------------------|
| `perpetual`    | One-time purchase, indefinite use | Traditional on-prem |
| `subscription` | Recurring, time-limited           | SaaS, cloud         |
| `volume`       | Bulk seats, single agreement      | Microsoft VLSC      |
| `site`         | Unlimited at one location         | Campus agreement    |
| `enterprise`   | Org-wide, often unlimited         | Platform licenses   |
| `oem`          | Bundled with hardware             | Pre-installed       |
| `open_source`  | Free/OSS                          | Community edition   |
| `trial`        | Time-limited evaluation           | 30-90 day trials    |

---

## License Statuses

| Status      | Description            |
|-------------|------------------------|
| `active`    | Valid, seats available |
| `expired`   | Past end date          |
| `suspended` | Temporarily disabled   |
| `revoked`   | Cancelled/terminated   |

---

## Creating a License

**Click "Create License" → Fill:**

### Basic Information
| Field           | Required | Notes                                   |
|-----------------|----------|-----------------------------------------|
| Name            | Yes      | Product name (e.g., "Microsoft 365 E5") |
| Type            | Yes      | From 8 types                            |
| Vendor          | No       | Publisher/reseller                      |
| Status          | Auto     | Starts `active`                         |
| Total Seats     | Yes      | Purchased quantity                      |
| Used Seats      | Auto     | Current allocations                     |
| Available Seats | Auto     | Total - Used                            |

### Dates
| Field        | Required | Notes                      |
|--------------|----------|----------------------------|
| Start Date   | Yes      | Coverage begins            |
| End Date     | No       | Null = perpetual           |
| Renewal Date | No       | For subscription reminders |

### Financial
| Field      | Notes               |
|------------|---------------------|
| Unit Cost  | Per seat            |
| Total Cost | Auto (seats × unit) |
| Currency   | From config         |

### Details
| Field            | Type      | Notes                       |
|------------------|-----------|-----------------------------|
| License Key      | Text      | Key/serial number           |
| Agreement Number | Text      | Contract reference          |
| Terms            | Key-Value | Renewal terms, restrictions |
| Notes            | Text      | Internal notes              |

---

## License List View

Columns:
- **Name**, **Type** (badge), **Vendor**, **Status** (badge), **Total Seats**, **Used Seats**, **Available Seats**, **Utilization %**, **End Date**, **Actions**

### Utilization Badge
- `success` — < 70%
- `warning` — 70–90%
- `danger` — > 90% or 0 available

### Filters
- Type, Status, Vendor
- Utilization (low, medium, high, critical)
- Expiring Soon (30/60/90 days)
- Has Available Seats

---

## Seat Allocation

### Allocate Seat
**From License View → "Allocate Seat" action:**

| Field           | Required | Notes                    |
|-----------------|----------|--------------------------|
| Assignable Type | Yes      | User / Asset             |
| Assignable      | Yes      | Specific user or asset   |
| Start Date      | Auto     | Today                    |
| End Date        | No       | For temporary allocation |
| Notes           | No       | Purpose, project         |

### What Happens
1. **LicenseAllocation** created
2. License `used_seats` +1, `available_seats` -1
3. If `available_seats < 5` → **Alert** (`type: license_low_seats`)

### Revoke Seat
**From License View → Allocations tab → "Revoke":**
1. Confirm → Allocation status → `revoked`
2. License `used_seats` -1, `available_seats` +1
3. Allocation `end_date` set

### Allocation Statuses
| Status    | Description        |
|-----------|--------------------|
| `active`  | Currently assigned |
| `revoked` | Returned early     |
| `expired` | End date passed    |

---

## Low Seat Alerts

- **Threshold**: 5 available seats (configurable)
- **Job**: Daily check via `CheckReorderPoints` (or similar)
- **Alert**: `severity: high`, `type: license_low_seats`
- **Notification**: License admins, IT managers

---

## Expiry Tracking

- **Subscription/Trial**: End date tracked
- **Renewal Date**: Separate field for advance notice
- **Alerts**: 30/60/90 days before expiry
- **Auto-expire**: Status → `expired` on end date (daily job)

---

## Compliance Reporting

### License Utilization Report
| License   | Total | Used | Available | % Used | Status   |
|-----------|-------|------|-----------|--------|----------|
| MS 365 E5 | 500   | 480  | 20        | 96%    | Critical |
| Adobe CC  | 50    | 35   | 15        | 70%    | OK       |

### Allocation Detail
- By User: All licenses assigned to user
- By Asset: All licenses on asset (for device-based)
- By Department: Rollup for chargeback

### Audit Readiness
- Export all allocations with dates
- Proof of purchase (cost, vendor, agreement)
- Current utilization vs. entitlement

---

## License View Page

Tabs:
| Tab | Contents |
|-----|----------|
| **Overview** | Summary, utilization gauge |
| **Allocations** | Active/revoked/expired seats |
| **Financial** | Costs, renewal info |

---

## Related Resources

| Resource | Link                                                         |
|----------|--------------------------------------------------------------|
| Vendors  | [18-administration.md#vendors](18-administration.md#vendors) |
| Assets   | [03-asset-management.md](03-asset-management.md)             |
| Users    | [18-administration.md#users](18-administration.md#users)     |
| Alerts   | [16-alerts-monitoring.md](16-alerts-monitoring.md)           |

---

[SCREENSHOT: License list with utilization badges]
[SCREENSHOT: Create License form]
[SCREENSHOT: Allocate Seat modal]
[SCREENSHOT: License View - Allocations tab]
[SCREENSHOT: Low Seat Alert]
