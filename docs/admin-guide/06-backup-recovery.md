# Backup & Recovery

Data protection strategies for the IMS.

---

## Backup Strategy

### What to Backup

| Component              | Method            | Frequency  | Retention |
|------------------------|-------------------|------------|-----------|
| **Database**           | mysqldump/pg_dump | Daily      | 30 days   |
| **File Storage**       | rsync/tar         | Daily      | 30 days   |
| **Environment Config** | Git/Manual        | On change  | Permanent |
| **Application Code**   | Git               | Continuous | Permanent |

---

## Database Backup

### MySQL

```bash
# Daily backup script
#!/bin/bash
DATE=$(date +%F_%H-%M)
mysqldump -u ims_user -p'secure_password' \
  --single-transaction \
  --routines \
  --triggers \
  ims > /backups/ims_db_$DATE.sql

# Compress
gzip /backups/ims_db_$DATE.sql

# Retain 30 days
find /backups -name "ims_db_*.sql.gz" -mtime +30 -delete
```

### PostgreSQL

```bash
pg_dump -U ims_user -h localhost -F c -b -v -f /backups/ims_db_$DATE.dump ims
```

### Automated (Cron)

```bash
# /etc/cron.daily/ims-backup-db
0 2 * * * /scripts/backup-db.sh >> /var/log/ims-backup.log 2>&1
```

---

## File Storage Backup

### Local Storage

```bash
# Backup public storage (uploads, media)
tar -czf /backups/ims_storage_$DATE.tar.gz \
  /var/www/ims/storage/app/public
```

### S3 Storage (If Configured)

```bash
# Sync to backup bucket
aws s3 sync s3://ims-assets s3://ims-assets-backup --delete
```

---

## Environment & Config Backup

```bash
# Version control .env.example (not .env!)
git add .env.example
git commit -m "Update env template"

# Backup actual .env (encrypted)
gpg --encrypt --recipient admin@company.com .env
mv .env.gpg /backups/env_$DATE.gpg
```

---

## Recovery Procedures

### Database Restore (MySQL)

```bash
# 1. Stop application
sudo supervisorctl stop ims-queue:*
systemctl stop nginx

# 2. Create fresh database
mysql -u root -p -e "DROP DATABASE ims; CREATE DATABASE ims CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 3. Restore
gunzip -c /backups/ims_db_2026-06-10_02-00.sql.gz | mysql -u ims_user -p ims

# 4. Run migrations (in case schema differs)
cd /var/www/ims
php artisan migrate --force

# 5. Restart
systemctl start nginx
sudo supervisorctl start ims-queue:*
```

### Database Restore (PostgreSQL)

```bash
pg_restore -U ims_user -d ims -v /backups/ims_db_2026-06-10_02-00.dump
```

### File Storage Restore

```bash
# Local
tar -xzf /backups/ims_storage_2026-06-10_02-00.tar.gz -C /

# Fix permissions
chown -R www-data:www-data /var/www/ims/storage
chmod -R 775 /var/www/ims/storage
```

### Full System Restore (Disaster Recovery)

```bash
# 1. Provision new server (same OS/PHP)
# 2. Deploy application code
git clone <repo> /var/www/ims
cd /var/www/ims
composer install --no-dev --optimize-autoloader

# 3. Restore database
# (see above)

# 4. Restore files
# (see above)

# 5. Restore .env
gpg --decrypt /backups/env_2026-06-10.gpg > .env

# 6. Rebuild & configure
npm ci --production
npm run build
php artisan storage:link
php artisan optimize

# 7. Configure web server, queue, cron
# (see Installation guide)

# 8. Verify
php artisan migrate:status
php artisan queue:monitor
```

---

## Point-in-Time Recovery (PITR)

### MySQL (Binary Logs)

```bash
# Enable binlog in mysqld.cnf
[mysqld]
log_bin = /var/log/mysql/mysql-bin.log
expire_logs_days = 7
server_id = 1

# Restore to specific time
mysqlbinlog --start-datetime="2026-06-10 14:30:00" \
  --stop-datetime="2026-06-10 14:45:00" \
  /var/log/mysql/mysql-bin.000001 | mysql -u ims_user -p ims
```

---

## Backup Verification

### Monthly Test Restore

```bash
# 1. Create test database
mysql -u root -p -e "CREATE DATABASE ims_test_restore;"

# 2. Restore latest backup
gunzip -c /backups/ims_db_latest.sql.gz | mysql -u root -p ims_test_restore

# 3. Verify key tables
mysql -u root -p ims_test_restore -e "SELECT COUNT(*) FROM assets; SELECT COUNT(*) FROM users;"

# 4. Cleanup
mysql -u root -p -e "DROP DATABASE ims_test_restore;"
```

### Checklist

- [ ] Backup completes without errors
- [ ] Backup file size reasonable (> 10MB for DB)
- [ ] Test restore works monthly
- [ ] Restore time documented (< 30 min)
- [ ] Off-site copy exists (S3, remote server)

---

## Off-Site Storage

### AWS S3

```bash
# Sync backups to S3
aws s3 sync /backups s3://ims-backups/production --storage-class GLACIER_IR
```

### Rsync to Remote

```bash
rsync -avz /backups/ backup-user@backup-server:/remote/backups/ims/
```

---

## Recovery Time Objectives

| Scenario                | RTO     | RPO               |
|-------------------------|---------|-------------------|
| Single table corruption | 15 min  | 24 hours          |
| Database server failure | 1 hour  | 24 hours          |
| Full data center loss   | 4 hours | 24 hours          |
| Accidental deletion     | 5 min   | 0 (point-in-time) |

---

## Related Resources

| Resource       | Link                                         |
|----------------|----------------------------------------------|
| Installation   | [01-installation.md](01-installation.md)     |
| Scheduled Jobs | [04-scheduled-jobs.md](04-scheduled-jobs.md) |

---

[SCREENSHOT: Backup script output]
[SCREENSHOT: S3 backup bucket structure]
