# Troubleshooting & FAQ

Common issues, solutions, and frequently asked questions.

---

## Quick Diagnosis

| Symptom                    | Likely Cause                 | Check                                       |
|----------------------------|------------------------------|---------------------------------------------|
| Can't edit asset           | Active assignment            | Return asset first                          |
| Stock not increasing       | Missing warehouse on receive | Select warehouse                            |
| SLA not calculating        | Missing SLA Definition       | Configure in System                         |
| Alerts not firing          | Queue worker down            | `php artisan queue:work`                    |
| Scheduled jobs not running | Cron not configured          | `* * * * * php artisan schedule:run`        |
| Export times out           | Too many rows                | Filter first, then export                   |
| Search returns no results  | Index not built              | `php artisan scout:import` (if using Scout) |

---

## Asset Issues

### "Why can't I edit this asset?"
**Cause**: Asset has an **active assignment**.
**Solution**: Go to **Asset Assignments** → Return the asset → Then edit.

### "Asset status won't change"
**Cause**: Validation blocking (e.g., can't move to `in_use` if not assigned).
**Solution**: Check status transition rules in [Core Concepts](02-core-concepts.md#asset-statuses-27-states).

### "Asset Tag already exists"
**Cause**: Duplicate tag (manual entry or import).
**Solution**: Use auto-generation or check existing assets.

### "Force Delete blocked"
**Cause**: Active relations (assignments, WOs, warranties).
**Solution**: Error message lists blocking relations. Resolve those first.

---

## Inventory Issues

### "I received stock but quantity didn't increase"
**Cause**: Warehouse not selected on receive form.
**Solution**: Always select destination warehouse when receiving.

### "Can't issue stock - 'Insufficient quantity'"
**Cause**: `Available = On Hand - Reserved` is less than requested.
**Solution**: Check reserved quantity. Release reservations if needed.

### "Transfer not showing in destination warehouse"
**Cause**: Only issued from source, not received at destination.
**Solution**: Complete both steps: Issue (transfer out) + Receive (transfer in).

### "Low stock alert not clearing"
**Cause**: Available still ≤ reorder point after receive.
**Solution**: Verify reorder point setting. Alert auto-clears when above threshold.

---

## Work Order Issues

### "SLA not calculating / showing breached incorrectly"
**Cause**: No SLA Definition matches priority + type.
**Solution**: Go to **System → SLA Definitions** → Create for each priority/type combo.

### "Work Order won't complete"
**Cause**: Required tasks not completed.
**Solution**: All tasks must be `completed` before WO can complete.

### "Can't assign technician"
**Cause**: User type not `technician` or not active.
**Solution**: Check user type in **System → Users**.

---

## Procurement Issues

### "Receive button not visible"
**Cause**: Order status not `ordered` or `partially_received`.
**Solution**: Advance status: `approved` → `ordered` first.

### "Partial receipt not working"
**Cause**: Quantity received > remaining on line item.
**Solution**: Enter quantity ≤ remaining.

---

## License Issues

### "Can't allocate seat - 'No seats available'"
**Cause**: `available_seats = 0`.
**Solution**: Revoke unused seats or purchase more.

### "License shows expired but subscription active"
**Cause**: End date set incorrectly.
**Solution**: Edit license → Update end date / renewal date.

---

## Alert & Notification Issues

### "Not receiving email notifications"
**Cause**: Mail config incorrect or queue not processing.
**Solution**: 
1. Check `.env` mail settings
2. Run `php artisan queue:work`
3. Test: `php artisan tinker` → `Notification::send(...)`

### "Slack notifications not posting"
**Cause**: Webhook URL invalid or channel archived.
**Solution**: Verify webhook in Admin → Settings → Notifications.

### "Too many alerts (alert fatigue)"
**Cause**: Thresholds too sensitive.
**Solution**: Adjust in code (`AlertService`, job thresholds) or disable specific alert types.

---

## Scheduled Job Issues

### "Daily jobs not running (warranty, depreciation, etc.)"
**Cause**: Cron not configured or scheduler not running.
**Solution**:
```bash
# Add to crontab (crontab -e)
* * * * * cd /path/to/ims && php artisan schedule:run >> /dev/null 2>&1

# Verify
php artisan schedule:list
```

### "Queue jobs stuck"
**Cause**: Worker died, memory limit, timeout.
**Solution**:
```bash
# Restart workers
php artisan queue:restart
php artisan queue:work --timeout=60 --memory=256

# Check failed jobs
php artisan queue:failed
php artisan queue:retry all
```

---

## Performance Issues

### "Page loads slowly"
**Cause**: Large dataset, missing indexes, N+1 queries.
**Solution**:
1. Apply filters before loading
2. Check `Debugbar` (if installed) for queries
3. Add database indexes on filtered columns

### "Export times out"
**Cause**: Too many rows.
**Solution**: Filter first, then export. Or use queued export.

---

## Data Issues

### "Imported data not showing"
**Cause**: Soft deleted, wrong scope, or cache.
**Solution**:
1. Enable "Trashed" filter
2. Clear cache: `php artisan cache:clear`
3. Check global scopes on model

### "Audit log missing entries"
**Cause**: Model doesn't use `HasAuditLog` trait.
**Solution**: Add trait to model, run migration.

---

## Filament/UI Issues

### "Table not showing new columns"
**Cause**: Browser cache or column preference saved.
**Solution**: 
1. Click Columns → Reset
2. Hard refresh: `Cmd/Ctrl + Shift + R`

### "Form field not saving"
**Cause**: Validation failing silently or mutator.
**Solution**: Check browser dev tools → Network → Response for 422 errors.

### "Modal won't close"
**Cause**: Focus trapped in required field.
**Solution**: `Tab` out of field, then `Esc`.

---

## Getting Help

### Before Reporting
1. Check **Laravel logs**: `storage/logs/laravel.log`
2. Check **Queue failed jobs**: `php artisan queue:failed`
3. Reproduce in incognito/private browser
4. Note: exact steps, expected vs actual, screenshots

### Log Locations
| Log         | Location                                    |
|-------------|---------------------------------------------|
| Application | `storage/logs/laravel.log`                  |
| Queue       | `storage/logs/laravel.log` (same)           |
| Schedule    | `storage/logs/schedule.log` (if configured) |
| Failed Jobs | `failed_jobs` table                         |

### Useful Commands
```bash
# Clear all caches
php artisan optimize:clear

# Rebuild optimized classes
php artisan optimize

# Check config
php artisan config:show

# Database status
php artisan migrate:status

# Queue status
php artisan queue:monitor
```

---

## FAQ

### General

**Q: Can I customize the dashboard per user?**
A: Not currently. Widgets are global. Use browser bookmarks for custom views.

**Q: How do I backup the system?**
A: See [Admin Guide → Backup & Recovery](admin-guide/06-backup-recovery.md).

**Q: Can I add custom fields without code?**
A: Use **Custom Attributes** (JSON) on Assets, or **Terms** (Key-Value) on Warranties.

### Assets

**Q: Can an asset have multiple locations?**
A: No, one location. Use **Asset Components** for sub-location tracking.

**Q: How do I track asset history across organizations?**
A: Use **Lifecycle Events** — complete audit trail.

### Inventory

**Q: Can I have negative stock?**
A: System prevents it via validation. Adjust if physical count differs.

**Q: How do I do a full physical inventory?**
A: Use **Stock Takes** (V2) — see [Stock Takes Guide](10-stock-takes.md).

### Work Orders

**Q: Can I create recurring work orders?**
A: Not natively. Use external scheduler or create manually from template.

---

## Escalation Path

| Level | Contact                        | Response    |
|-------|--------------------------------|-------------|
| 1     | Team Lead / Super User         | 1 hour      |
| 2     | System Admin                   | 4 hours     |
| 3     | Vendor Support (if applicable) | 24 hours    |
| 4     | Development Team               | Next sprint |

---

[SCREENSHOT: Common error messages]
[SCREENSHOT: Queue failed jobs view]
[SCREENSHOT: Laravel log example]
