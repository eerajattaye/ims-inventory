# Installation Guide

Complete setup instructions for the Inventory Management System.

---

## System Requirements

| Component | Version |
|-----------|---------|
| PHP | 8.3+ |
| Composer | 2.x |
| Node.js | 20+ |
| Database | MySQL 8.0+ / PostgreSQL 15+ / SQLite |
| Redis | 7+ (for queues, cache) |
| Web Server | Nginx / Apache |

---

## Quick Start (Development)

```bash
# 1. Clone repository
git clone <repository-url> ims
cd ims

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Environment setup
cp .env.example .env
php artisan key:generate

# 5. Configure database in .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=ims
# DB_USERNAME=root
# DB_PASSWORD=

# 6. Run migrations & seeders
php artisan migrate --seed

# 7. Build assets
npm run build

# 8. Start development server
composer run dev
```

> `composer run dev` starts: Laravel server, Vite, Queue worker, Log viewer (Pail)

---

## Production Deployment

### 1. Server Preparation

```bash
# Ubuntu/Debian
sudo apt update
sudo apt install nginx php8.3-fpm php8.3-mysql php8.3-redis php8.3-xml php8.3-mbstring php8.3-curl php8.3-zip php8.3-gd php8.3-bcmath

# Enable PHP extensions
sudo phpenmod -v 8.3 redis xml mbstring curl zip gd bcmath
```

### 2. Application Deployment

```bash
# Clone to /var/www/ims
cd /var/www
git clone <repository-url> ims
cd ims

# Install dependencies (no dev)
composer install --no-dev --optimize-autoloader
npm ci --production
npm run build

# Environment
cp .env.example .env
# Edit .env with production values
php artisan key:generate

# Database
php artisan migrate --force

# Storage link
php artisan storage:link

# Permissions
sudo chown -R www-data:www-data /var/www/ims
sudo chmod -R 775 storage bootstrap/cache
```

### 3. Nginx Configuration

```nginx
server {
    listen 80;
    server_name ims.yourdomain.com;
    root /var/www/ims/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
}
```

### 4. SSL (Let's Encrypt)

```bash
sudo certbot --nginx -d ims.yourdomain.com
```

### 5. Queue Workers (Supervisor)

```ini
# /etc/supervisor/conf.d/ims-worker.conf
[program:ims-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/ims/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/ims/storage/logs/queue.log
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start ims-queue:*
```

### 6. Scheduler (Cron)

```bash
# Add to crontab (crontab -e for www-data)
* * * * * cd /var/www/ims && php artisan schedule:run >> /dev/null 2>&1
```

---

## Environment Variables

### Required
```env
APP_NAME="IMS"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://ims.yourdomain.com

APP_KEY=base64:...generated...

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ims
DB_USERNAME=ims_user
DB_PASSWORD=secure_password

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

### Optional
```env
# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailgun.org
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"

# Slack Notifications
SLACK_WEBHOOK_URL=https://hooks.slack.com/services/...

# File Storage (S3)
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=ims-assets

# Horizon (if using)
HORIZON_PREFIX=ims
```

---

## Database Setup

### MySQL
```sql
CREATE DATABASE ims CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'ims_user'@'%' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON ims.* TO 'ims_user'@'%';
FLUSH PRIVILEGES;
```

### PostgreSQL
```sql
CREATE DATABASE ims;
CREATE USER ims_user WITH ENCRYPTED PASSWORD 'secure_password';
GRANT ALL PRIVILEGES ON DATABASE ims TO ims_user;
```

---

## Verification Checklist

| Check | Command |
|-------|---------|
| App loads | Visit `https://ims.yourdomain.com/admin` |
| Login works | Admin credentials from seeder |
| Queue running | `php artisan queue:monitor` |
| Scheduler running | `php artisan schedule:list` |
| Storage linked | `ls -la public/storage` |
| Logs writing | `tail -f storage/logs/laravel.log` |

---

## Troubleshooting

| Issue | Solution |
|-------|----------|
| 500 Error | Check `storage/logs/laravel.log`, run `php artisan optimize:clear` |
| Assets 404 | Run `npm run build`, check Nginx root |
| Queue not processing | Check Supervisor status, Redis connection |
| Migrations fail | Verify DB credentials, run `php artisan migrate:status` |
| Permission denied | Fix `storage` and `bootstrap/cache` permissions |

---

## Upgrading

```bash
cd /var/www/ims
git pull origin main
composer install --no-dev --optimize-autoloader
npm ci --production
npm run build
php artisan migrate --force
php artisan optimize:clear
php artisan queue:restart
sudo supervisorctl restart ims-queue:*
```

---

## Backup Before Upgrade

```bash
# Database
mysqldump -u ims_user -p ims > backup_$(date +%F).sql

# Files
tar -czf storage_backup_$(date +%F).tar.gz storage/app/public
```

---

[SCREENSHOT: Successful installation dashboard]
[SCREENSHOT: Supervisor status showing queue workers]