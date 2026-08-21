# Inventory Management System — User Manual

This manual explains how to install, start, configure, and use the Inventory Management System (IMS). The application is built with Laravel and FilamentPHP and is accessed through a web browser.

## 1. What the system manages

IMS provides one place to manage:

- Assets, categories, types, components, accessories, assignments, transfers, disposal requests, and lifecycle history
- Software licenses and their seat allocations
- Inventory warehouses, stock balances, transactions, warehouse transfers, and stock takes
- Maintenance records, warranties, work orders, and SLA monitoring
- Procurement orders and receiving
- Locations, departments, vendors, tags, users, alerts, and activity logs
- Dashboard indicators for asset status, active alerts, low stock, maintenance, transfers, and SLA performance
- Filterable operational and financial reports with CSV export

## 2. System requirements

Install the following before setting up the application:

- PHP 8.4 or 8.5 with the extensions required by Laravel
- Composer
- Node.js and npm
- MySQL or MariaDB
- A web server, Laravel Herd, or the PHP development server

For production use, the server must also run the Laravel queue worker and scheduler continuously.

## 3. First-time installation

Open a terminal in the project directory and install the application:

```powershell
composer run setup
```

The setup command installs PHP and JavaScript dependencies, creates `.env` when necessary, generates the application key, runs database migrations, and builds the frontend assets.

Before running it, confirm the database settings in `.env`:

```dotenv
APP_NAME="Inventory Management System"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ims
DB_USERNAME=root
DB_PASSWORD=
```

Create the configured database before running migrations. If setup was already run before the database was ready, run:

```powershell
php artisan migrate
```

To add demonstration data, including sample assets and users, run:

```powershell
php artisan db:seed
```

Create the public link required for uploaded asset photos and documents:

```powershell
php artisan storage:link
```

> **Important:** Seeding is intended for development or demonstration environments. Do not seed a live database containing real information.

## 4. Starting the application

For local development, start the web server, queue, log viewer, and frontend builder together:

```powershell
composer run dev
```

Open the administration panel at:

```text
http://localhost:8000/admin
```

When using Laravel Herd, use the local Herd address followed by `/admin`, for example `http://ims.test/admin`.

### Demonstration login

After running the seeders, the main demonstration account is:

- Email: `admin@ims.com`
- Password: `password`

Other seeded accounts use the same demonstration password:

- `it.manager@example.com`
- `net.eng@example.com`
- `procurement@example.com`
- `facilities@example.com`

Change or remove all demonstration passwords before real use.

## 5. User roles

IMS supports these user types:

- **Admin:** system administration and full operational access
- **Manager:** management and approval-oriented work
- **Technician:** maintenance and assigned operational work
- **Viewer:** read-oriented access where permitted

An inactive user cannot enter the administration panel. Admins can manage accounts from **System → Users**, including the user's type, default location, timezone, and active state.

## 6. Recommended initial configuration

Configure master data before entering day-to-day records. A useful order is:

1. Create **Locations** and any parent/child location structure.
2. Create **Departments** and assign department heads.
3. Add **Vendors** and their contact or contract details.
4. Add **Asset Categories**, **Asset Types**, and **Tags**.
5. Create **Inventory Warehouses**.
6. Create **SLA Definitions** for work-order priorities, including response and resolution targets.
7. Create user accounts and assign appropriate roles and default locations.
8. Add initial inventory stock and assets.

The left sidebar is arranged into six sections: **Asset Management**, **Software & Licenses**, **Operation**, **Inventory Management**, **Reports**, and **System**.

## 7. Reports

Open **Reports → Reports** to review consolidated information without changing operational records. Available reports include asset register and valuation, inventory stock, maintenance, work orders and SLA performance, and procurement spend.

Use the date, location, warehouse, vendor, and status filters as applicable. Summary cards and the preview table update together. Select **Export CSV** to download all matching records; the on-screen preview is limited to the newest 100 rows.

Admins and managers can access financial asset and procurement reports. Technicians and viewers receive the operational inventory, maintenance, and work-order reports.

## 8. Dashboard and alerts

The dashboard summarizes important conditions such as asset status, active alerts, low stock, upcoming maintenance, transfers in transit, and SLA performance.

Use **System → Alerts** to review generated warnings. Depending on the alert state, available actions include:

- **Acknowledge:** confirm that someone has reviewed the alert
- **Resolve:** record that the underlying issue was corrected
- **Dismiss:** close an alert that requires no further work

Dashboard values and alerts depend on the scheduler and queue running correctly.

## 9. Asset management

### Create an asset

Go to **Asset Management → Assets → New Asset** and enter the identifying, financial, location, ownership, warranty, and maintenance information.

Important fields include:

- Asset tag or barcode and asset name
- Asset type, category, status, and lifecycle phase
- Purchase cost, salvage value, purchase date, depreciation method, and useful life
- Vendor, current location, and optional source warehouse
- Warranty and maintenance dates
- Main photo, supporting documents, and tags

If a source warehouse is selected, ensure sufficient stock exists before creating the asset.

### Work with an asset

Open an asset record to use its operational actions:

- **Assign:** assign the asset to a user, department, or supported assignee
- **Change Status:** move it to an appropriate operational status
- **Request Transfer:** begin a controlled location transfer
- **Disposal:** submit it for disposal review
- **Rebuild Depreciation Schedule:** an admin/manager correction tool that recalculates book value after financial details change; ordinary monthly depreciation is automatic
- **Check Warranty:** review its warranty condition

Use **Asset Assignments** for assignment and expected-return tracking. Components and accessories can be recorded separately and associated with their asset.

### Asset transfers

A transfer records the source and destination and preserves its custody history. Submit the transfer request, approve it where authorized, and complete it only when the asset has physically arrived. Cancelling an unfinished transfer leaves the asset at its existing location.

### Disposal requests

Create a disposal request from the asset's **Disposal** action. The request can be reviewed, approved or rejected, and completed. Completion records financial and compliance details and moves the asset into its terminal disposal state. Do not complete a disposal until physical disposal, sale, destruction, and any required data sanitization have actually occurred.

### Lifecycle history

Use **Asset Lifecycle Events** or the asset's lifecycle page to inspect important changes. This history supports traceability and should not be treated as ordinary editable master data.

## 10. Inventory management

### Warehouses and stock

Create warehouses first, then use **Inventory Stocks** to maintain the quantity, reorder point, and related item details for each warehouse. The low-stock dashboard and scheduled reorder checks use these values.

**Inventory Transactions** provide the movement history. Prefer the supplied workflow actions rather than manually changing quantities, because the workflows validate stock and create traceable transactions.

### Warehouse transfers

Use **Inventory Transfers** to move quantities between warehouses. The normal progression is:

1. Create and submit the transfer.
2. Approve or reject it.
3. Mark an approved transfer as in transit when it leaves the source warehouse.
4. Complete and reconcile it when the destination confirms receipt.
5. Cancel only while the workflow permits cancellation.

Enter actual received quantities accurately. Variances should be reconciled rather than hidden by directly editing stock.

### Stock takes

Use **Stock Takes** for physical inventory verification:

1. Create a stock take for a warehouse.
2. Start the count to capture the expected stock snapshot.
3. Enter counted quantities in the stock-take items.
4. Review calculated variances.
5. Approve adjustments where required.
6. Apply the adjustments and complete the stock take.

Do not make unrelated stock edits during an active count unless your internal procedure accounts for them.

## 11. Maintenance, warranties, and work orders

### Maintenance records

Use **Maintenance Records** to record work performed on an asset, its dates, cost, performer, and resulting maintenance information. Accurate next-maintenance dates allow the daily maintenance check to generate useful alerts.

### Warranties

Use **Warranties** to record coverage and expiry information. The daily warranty check creates warnings for relevant upcoming or expired warranties.

### Work orders

Create a work order under **Operation → Work Orders**, select the related asset or location, assign a technician, and enter priority, cost estimates, due dates, and SLA information where applicable.

The common workflow is:

1. Create the work order; its number is generated automatically.
2. Submit it for review.
3. An authorized manager or administrator approves it.
4. Use **Start Work** when work actually begins.
5. Enter completion notes, actual cost, and relevant dates, then use **Complete**.
6. Close or cancel it only according to the organization's procedure.

The SLA monitor checks open work orders regularly. Missing or inaccurate deadlines can produce misleading dashboard results.

## 12. Procurement

Use **Operation → Procurements** to record purchasing requirements and vendor orders. An order number is generated automatically, and procurement follows controlled stages: draft, submission, approval, ordering, and receipt. Use the supplied workflow actions rather than changing a status in the form.

When goods arrive, record received quantities through the procurement receiving workflow. This ensures warehouse stock and procurement history remain synchronized. Do not mark an order fully received if items are outstanding or damaged.

## 13. Software licenses

Use **Software & Licenses → Software Licenses** to record license ownership, total seats, usage, cost, vendor, and renewal or expiry information.

Allocate seats only through the provided allocation workflow. IMS prevents allocation beyond the available seat count. Revoking an active allocation releases its seat; repeatedly revoking the same allocation does not release additional seats.

Review expiry dates and available seats regularly. License allocation tracking does not replace the vendor's legal license terms.

## 14. Search, filters, and bulk actions

Most list pages support search, column sorting, filters, and selectable rows. Use filters to narrow records by status, location, category, warehouse, or other available fields.

Bulk actions affect every selected row. Confirm the selection and action carefully, particularly when activating, deactivating, deleting, restoring, approving, or resolving records.

Soft-deleted records can be restored where the resource provides a restore action. Force deletion is permanent and should be limited to authorized administrators.

## 15. Background processing

The application schedules these automated tasks:

- Monthly asset depreciation
- Daily warranty checks
- SLA monitoring every 15 minutes
- Daily reorder-point checks
- Daily maintenance-due checks
- Hourly expired-reservation cleanup
- Daily inventory-transfer reminders
- Daily delayed-transfer checks

### Local development

`composer run dev` starts the queue listener, but the scheduler must still be invoked by the operating system or run in a separate terminal when testing scheduled behavior:

```powershell
php artisan schedule:work
```

### Production

Run a persistent queue worker under a process supervisor:

```powershell
php artisan queue:work --tries=3
```

Configure the operating system to execute the following every minute:

```powershell
php artisan schedule:run
```

Only one scheduler should run for a single-server installation. The scheduled tasks already use overlap protection where appropriate.

## 16. Routine administration

Recommended routine checks:

- **Daily:** review active alerts, failed jobs, SLA warnings, maintenance due, low stock, delayed transfers, and expiring warranties
- **Weekly:** review incomplete work orders, outstanding procurement receipts, active transfers, license availability, and overdue assignments
- **Monthly:** reconcile stock, review depreciation, validate inactive users, and inspect activity logs
- **Before upgrades:** back up the database and uploaded files, place the app in maintenance mode, and test the upgrade outside production

Useful health checks include:

```powershell
php artisan migrate:status
php artisan schedule:list
php artisan test
php artisan queue:failed
```

## 17. Backup and recovery

The application does not replace an infrastructure backup system. Back up both:

- The MySQL/MariaDB database
- Uploaded files, especially `storage/app/public`

Store backups outside the application server, encrypt sensitive backups, define a retention policy, and periodically test restoration in a safe environment.

## 18. Troubleshooting

### The admin page does not open

- Confirm the application is running and open the address ending in `/admin`.
- Confirm `APP_URL` is correct.
- Run `php artisan optimize:clear` after changing environment settings.

### Login is rejected

- Confirm the email and password are correct.
- Confirm the user is active.
- If demonstration data was expected, confirm `php artisan db:seed` completed successfully.

### Images or documents do not display

Run `php artisan storage:link` and confirm the web server can read the storage directory.

### Alerts or automated updates do not appear

Run `php artisan schedule:list` to confirm tasks are registered. Confirm the scheduler and queue worker are running, then inspect failed jobs with `php artisan queue:failed`.

### A change is not visible after deployment

Run:

```powershell
php artisan optimize:clear
npm run build
```

### A database error appears

Check the database values in `.env`, confirm the database server is available, then run `php artisan migrate:status`. Do not run destructive migration commands against production data.

## 19. Security guidance

- Replace all seeded passwords immediately.
- Disable users who no longer require access.
- Give users the least-privileged role suitable for their work.
- Use HTTPS in production.
- Set `APP_ENV=production` and `APP_DEBUG=false` in production.
- Protect `.env`, database credentials, uploaded documents, and backups.
- Review activity logs and suspicious account behavior.
- Keep PHP, Laravel, Filament, and Composer packages patched after testing updates.
- Never use demonstration data or credentials in production.

## 20. Getting help

When reporting a problem, provide:

- The page and action being used
- The affected record number or asset tag
- The time the problem occurred
- The exact error message or a screenshot
- Whether the queue worker and scheduler were running

Do not include passwords, database credentials, private license keys, or confidential documents in a support request.
