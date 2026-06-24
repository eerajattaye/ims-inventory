# Asset Disposal (V2)

Formal disposal workflow for retired assets with approval, method tracking, and financial recording.

---

## Navigation

**Asset View → "Request Disposal" action** (when asset eligible)
**Asset Management → Asset Disposals** (if resource exists)

> **Note**: V2 feature. Full Filament resource may be in development.

---

## Disposal Eligibility

Asset must be in one of these statuses:
- `retired`
- `pending_disposal`
- `disposed` (for re-processing)

> Blocked if: Active assignments, in-progress work orders, active warranties.

---

## Disposal Methods (5)

| Method | Description | Financial Impact |
|--------|-------------|------------------|
| `sell` | Sell to third party | Revenue recognized |
| `donate` | Donate to organization | Charitable deduction |
| `scrap` | Scrap for materials | Minimal recovery |
| `recycle` | Certified e-waste recycling | Cost or small credit |
| `return_to_vendor` | Return per lease/buyback | Credit per agreement |

---

## Disposal Status Workflow

```
pending → approved → completed
           ↘ rejected
```

| Status | Description | Actions |
|--------|-------------|---------|
| `pending` | Submitted, awaiting approval | Approve, Reject, Cancel |
| `approved` | Approved, ready for execution | Complete, Cancel |
| `completed` | Disposal executed, documented | — |
| `rejected` | Not approved | Resubmit |

---

## Requesting Disposal

**From Asset View → "Request Disposal" action:**

1. Select **Disposal Method** (from 5)
2. Enter **Expected Value** (if sell/return)
3. Enter **Disposal Cost** (if recycle/scrap)
4. **Required**: Justification/Reason
5. Optional: Preferred vendor, certificates needed
6. Submit → Creates **DisposalRequest** (`pending`)

### DisposalRequest Fields
| Field | Notes |
|-------|-------|
| Asset | Link |
| Requested By | Auto (current user) |
| Method | From 5 methods |
| Expected Value | Revenue estimate |
| Disposal Cost | Expense estimate |
| Net Value | Auto (Expected - Cost) |
| Justification | Required |
| Preferred Vendor | If known |
| Certificates Required | Data wipe, environmental |

---

## Approval Workflow (Admin)

**Asset Management → Asset Disposals → Filter: `pending`**

### Approve
1. Review request, asset value, method
2. Click **Approve**
3. Optional: Assign disposal vendor, set deadline
4. Status → `approved`
5. Asset status → `pending_disposal`

### Reject
1. Click **Reject**
2. **Required**: Rejection reason
3. Status → `rejected`
4. Asset status unchanged

---

## Executing Disposal

**When status = `approved`:**

1. Click **Complete**
2. Enter **Actual Value** received/paid
3. Enter **Actual Cost** incurred
4. **Required**: Completion notes
5. Upload certificates (data wipe, recycling cert)
6. Confirm → Status → `completed`

### What Happens
- Asset status → `disposed`
- **DisposalRequest** linked to asset
- **AssetLifecycleEvent** created (`disposal`)
- Financial impact recorded
- Certificates attached to asset media

---

## Data Sanitization (IT Assets)

For assets with storage:
1. **Required**: Data wipe certificate
2. **Standard**: NIST 800-88 / DoD 5220.22-M
3. **Verification**: Third-party or internal audit
4. **Certificate** uploaded to disposal request

---

## Environmental Compliance

For `recycle` / `scrap`:
- **Certified Recycler** (R2, e-Stewards)
- **Certificate of Recycling** uploaded
- **Hazardous Materials** documented
- **Chain of Custody** maintained

---

## Financial Recording

| Method | Revenue | Expense | Asset Write-off |
|--------|---------|---------|-----------------|
| `sell` | Actual Value | Disposal Cost | Book Value |
| `donate` | Fair Market Value | Disposal Cost | Book Value |
| `scrap` | Scrap Value | Disposal Cost | Book Value |
| `recycle` | Credit (if any) | Recycling Cost | Book Value |
| `return_to_vendor` | Vendor Credit | Shipping Cost | Book Value |

> **Gain/Loss** = Net Proceeds - Book Value at disposal

---

## Reporting

### Disposal Summary
- By method, period, department
- Total gain/loss
- Environmental compliance rate

### Asset Disposal History
- Per asset: full chain from retirement to disposal
- Certificates, approvals, financials

### Vendor Performance
- Disposal vendors used
- Cost/revenue by vendor
- Certificate timeliness

---

## Bulk Operations

| Action | Use Case |
|--------|----------|
| Bulk Request | Multiple retired assets |
| Bulk Approve | Pre-approved methods |
| Export | Compliance audit |

---

## Related Resources

| Resource | Link |
|----------|------|
| Asset Management | [03-asset-management.md](03-asset-management.md) |
| Asset Lifecycle | [06-asset-lifecycle.md](06-asset-lifecycle.md) |
| Vendors | [18-administration.md#vendors](18-administration.md#vendors) |

---

[SCREENSHOT: Request Disposal modal with method dropdown]
[SCREENSHOT: Disposal Request list with status badges]
[SCREENSHOT: Approve Disposal modal]
[SCREENSHOT: Complete Disposal modal with certificate upload]
[SCREENSHOT: Disposal financial summary]