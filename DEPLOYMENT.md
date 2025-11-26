# ZA-POS Deployment Guide

## 🚀 Quick Start

### Prerequisites

-   PHP >= 8.1
-   Composer
-   Node.js & NPM
-   MySQL >= 8.0
-   Apache/Nginx (Laragon recommended)

### Installation Steps

1. **Clone & Setup**

```bash
cd c:\laragon\www
git clone <repository-url> za-pos
cd za-pos
```

2. **Install Dependencies**

```bash
composer install
npm install
```

3. **Environment Configuration**

```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure Database**
   Edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=za_pos
DB_USERNAME=root
DB_PASSWORD=
```

5. **Run Migrations & Seeders**

```bash
php artisan migrate:fresh --seed
```

6. **Build Assets**

```bash
npm run build
```

7. **Create Storage Link**

```bash
php artisan storage:link
```

8. **Start Server**

**Option A: Laravel Artisan (Development)**

```bash
php artisan serve
```

Access: http://127.0.0.1:8000

**Option B: Laragon (Recommended)**

-   Place project in `c:\laragon\www\za-pos`
-   Access: http://localhost/za-pos/public
-   Or configure virtual host: http://za-pos.test

### Default Credentials

**Administrator**

-   Email: admin@zapos.com
-   Password: password

**Kasir**

-   Email: kasir@zapos.com
-   Password: password

**Customer**

-   Email: customer@zapos.com
-   Password: password

## 📁 Project Structure

```
za-pos/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin controllers
│   │   │   ├── Cashier/        # Cashier controllers
│   │   │   ├── CustomerController.php
│   │   │   └── CartController.php
│   │   └── Middleware/
│   │       └── RoleMiddleware.php
│   └── Models/
│       ├── Category.php
│       ├── Product.php
│       ├── Transaction.php
│       ├── TransactionDetail.php
│       └── User.php
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── images/                 # Upload images here
│   └── index.php
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── admin/
│       ├── cashier/
│       ├── customer/
│       ├── components/
│       └── welcome.blade.php
└── routes/
    └── web.php
```

## 🔧 Configuration

### Virtual Host Setup (Apache/Laragon)

**Option 1: Using Laragon**

1. Right-click Laragon tray icon
2. Apache > Sites > Add...
3. Enter: za-pos.test
4. Point to: c:\laragon\www\za-pos\public

**Option 2: Manual Apache Config**

Create `c:\laragon\etc\apache2\sites-enabled\za-pos.conf`:

```apache
<VirtualHost *:80>
    ServerName za-pos.test
    DocumentRoot "c:/laragon/www/za-pos/public"

    <Directory "c:/laragon/www/za-pos/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Edit `C:\Windows\System32\drivers\etc\hosts`:

```
127.0.0.1 za-pos.test
```

Restart Apache.

### Storage Permissions

Ensure writable permissions:

```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

Windows (no action needed if using Laragon)

## 🎨 Asset Compilation

### Development Mode

```bash
npm run dev
```

-   Hot reload enabled
-   Unminified assets
-   Source maps included

### Production Build

```bash
npm run build
```

-   Minified CSS/JS
-   Optimized for performance
-   No source maps

### Watch Mode

```bash
npm run dev -- --watch
```

## 🗄️ Database Management

### Fresh Install

```bash
php artisan migrate:fresh --seed
```

### Backup Database

```bash
php artisan db:backup
```

### Reset Database

```bash
php artisan migrate:rollback --step=10
php artisan migrate
php artisan db:seed
```

## 🚀 Deployment to Production

### 1. Server Requirements

-   PHP 8.1+
-   MySQL 8.0+
-   Composer 2.x
-   Node.js 18+
-   SSL Certificate (Let's Encrypt)

### 2. Optimization Commands

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Build production assets
npm run build
```

### 3. Environment Setup

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database
DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_DATABASE=your-db-name
DB_USERNAME=your-db-user
DB_PASSWORD=strong-password

# Mail (for notifications)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

### 4. Security Checklist

-   [ ] Change all default passwords
-   [ ] Update APP_KEY
-   [ ] Set APP_DEBUG=false
-   [ ] Configure HTTPS/SSL
-   [ ] Setup firewall rules
-   [ ] Enable rate limiting
-   [ ] Regular database backups
-   [ ] Update dependencies regularly

### 5. Apache/Nginx Configuration

**Apache (.htaccess exists in public/)**
Ensure mod_rewrite enabled:

```bash
a2enmod rewrite
systemctl restart apache2
```

**Nginx**

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/za-pos/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## 🐛 Troubleshooting

### Issue: Blank Page / 500 Error

**Solution:**

```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
chmod -R 775 storage bootstrap/cache
```

### Issue: Assets Not Loading

**Solution:**

```bash
npm run build
php artisan storage:link
```

### Issue: Database Connection Error

**Solution:**

-   Check `.env` database credentials
-   Ensure MySQL is running
-   Test connection: `php artisan migrate:status`

### Issue: Permission Denied

**Solution (Linux):**

```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### Issue: Class Not Found

**Solution:**

```bash
composer dump-autoload
php artisan clear-compiled
```

## 📊 Monitoring & Maintenance

### Logs Location

```
storage/logs/laravel.log
```

### Clear Old Logs

```bash
php artisan log:clear
```

### Database Optimization

```bash
php artisan db:optimize
```

### Check Application Health

```bash
php artisan health:check
```

## 🔄 Update Procedure

1. **Backup First!**

```bash
cp .env .env.backup
mysqldump -u root za_pos > backup-$(date +%Y%m%d).sql
```

2. **Pull Updates**

```bash
git pull origin main
```

3. **Update Dependencies**

```bash
composer install --no-dev
npm install
```

4. **Run Migrations**

```bash
php artisan migrate --force
```

5. **Rebuild Assets**

```bash
npm run build
```

6. **Clear Cache**

```bash
php artisan optimize:clear
php artisan optimize
```

## 📝 Additional Commands

### Generate New Controller

```bash
php artisan make:controller Admin/NewController
```

### Generate Model with Migration

```bash
php artisan make:model NewModel -m
```

### Run Specific Seeder

```bash
php artisan db:seed --class=UserSeeder
```

### Create Admin User Manually

```bash
php artisan tinker
```

Then in tinker:

```php
User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => Hash::make('password'),
    'role' => 'admin'
]);
```

## 🆘 Support

For issues or questions:

-   Check logs: `storage/logs/laravel.log`
-   Run diagnostics: `php artisan about`
-   Check routes: `php artisan route:list`
-   Check migrations: `php artisan migrate:status`

## 📄 License

Proprietary - All rights reserved

---

**Version**: 1.0.0  
**Last Updated**: {{ date('Y-m-d') }}
