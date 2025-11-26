# ZA-POS - Modern Point of Sale System 🛒<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

**Sistem Point of Sale Modern untuk Bisnis Retail Anda**<p align="center">

<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>

[![Laravel](https://img.shields.io/badge/Laravel-10.x-red.svg)](https://laravel.com)<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>

[![PHP](https://img.shields.io/badge/PHP-8.1+-blue.svg)](https://php.net)<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>

[![Tailwind](https://img.shields.io/badge/Tailwind-3.x-38bdf8.svg)](https://tailwindcss.com)<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>

</p>

---

## About Laravel

## 🎯 Tentang ZA-POS

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

ZA-POS adalah sistem Point of Sale lengkap dengan fitur:

-   ✅ Multi-role (Administrator, Kasir, Customer)- [Simple, fast routing engine](https://laravel.com/docs/routing).

-   ✅ Real-time inventory management- [Powerful dependency injection container](https://laravel.com/docs/container).

-   ✅ Shopping cart & checkout untuk customer- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.

-   ✅ Laporan penjualan dengan grafik- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).

-   ✅ Responsive design (desktop, tablet, mobile)- Database agnostic [schema migrations](https://laravel.com/docs/migrations).

-   ✅ Multiple payment methods- [Robust background job processing](https://laravel.com/docs/queues).

-   [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

## 🚀 Quick Start

Laravel is accessible, powerful, and provides tools required for large, robust applications.

### Instalasi

## Learning Laravel

```bash

# 1. Clone & masuk directoryLaravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

cd c:\laragon\www\za-pos

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

# 2. Install dependencies

composer installIf you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

npm install

## Laravel Sponsors

# 3. Setup environment

cp .env.example .envWe would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

php artisan key:generate

### Premium Partners

# 4. Configure database di .env

DB_DATABASE=za_pos- **[Vehikl](https://vehikl.com/)**

DB_USERNAME=root- **[Tighten Co.](https://tighten.co)**

DB_PASSWORD=- **[WebReinvent](https://webreinvent.com/)**

- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**

# 5. Run migrations & seeders- **[64 Robots](https://64robots.com)**

php artisan migrate:fresh --seed- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**

- **[Cyber-Duck](https://cyber-duck.co.uk)**

# 6. Build assets- **[DevSquad](https://devsquad.com/hire-laravel-developers)**

npm run build- **[Jump24](https://jump24.co.uk)**

- **[Redberry](https://redberry.international/laravel/)**

# 7. Create storage link- **[Active Logic](https://activelogic.com)**

php artisan storage:link- **[byte5](https://byte5.de)**

- **[OP.GG](https://op.gg)**

# 8. Start server

php artisan serve## Contributing

```

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

Access: **http://127.0.0.1:8000**

## Code of Conduct

### Default Login

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

**Administrator**

-   Email: `admin@zapos.com`## Security Vulnerabilities

-   Password: `password`

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

**Kasir**

-   Email: `kasir@zapos.com`## License

-   Password: `password`

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

**Customer**

-   Email: `customer@zapos.com`
-   Password: `password`

## 📋 Fitur Utama

### 👨‍💼 Administrator

-   Dashboard dengan analytics & grafik Chart.js
-   CRUD Produk dengan upload gambar
-   CRUD Kategori produk
-   User management (tambah, edit, hapus user)
-   Laporan penjualan (export PDF/Excel)
-   Settings toko

### 👨‍💻 Kasir

-   POS fullscreen interface
-   Scan barcode produk
-   Process transaksi
-   Multi payment methods
-   Print struk/receipt
-   Transaction history

### 🛒 Customer

-   Browse product catalog (filter, search, sort)
-   Product detail page
-   Shopping cart dengan AJAX updates
-   Checkout dengan pilihan pembayaran
-   Order history
-   Print receipt

## 🛠️ Tech Stack

-   **Backend**: Laravel 10.x, PHP 8.1+
-   **Database**: MySQL 8.0
-   **Frontend**: Tailwind CSS 3.x, Vite
-   **Font**: Poppins (via Bunny CDN)
-   **Icons**: Bootstrap Icons 1.11.1
-   **Charts**: Chart.js
-   **Auth**: Laravel Breeze

## 📁 Project Structure

```
za-pos/
├── app/Http/Controllers/
│   ├── Admin/           # Admin controllers
│   ├── Cashier/         # Kasir controllers
│   ├── CustomerController.php
│   └── CartController.php
├── resources/views/
│   ├── admin/
│   ├── cashier/
│   ├── customer/        # Customer shopping pages
│   ├── components/
│   └── welcome.blade.php
├── routes/web.php       # 12 customer routes + admin + kasir
└── database/migrations/ # 6 tables
```

## 🎨 Design System

**Color Palette:**

-   Primary: `#AC1754` (Dark Pink)
-   Secondary: `#E53888` (Medium Pink)
-   Accent: `#F37199` (Light Pink)
-   Light: `#F7A8C4` (Lightest Pink)

**Typography:**

-   Font: Poppins (300, 400, 500, 600, 700, 800)

**Icons:**

-   Bootstrap Icons v1.11.1

## 📝 Database Schema

6 Tables:

1. `users` - User authentication & roles
2. `categories` - Product categories
3. `products` - Products dengan stock tracking
4. `transactions` - Transaction records
5. `transaction_details` - Transaction items
6. `settings` - Store configuration

## 🔐 Security

-   Laravel Breeze authentication
-   Role-based middleware
-   CSRF protection
-   Password hashing (Bcrypt)
-   SQL injection protection (Eloquent ORM)
-   XSS protection (Blade auto-escaping)

## 🔄 User Workflows

**Customer:**

```
Register → Login → Browse → Add to Cart → Checkout →
Select Payment → Confirm → Wait Approval → Receipt
```

**Kasir:**

```
Login → POS → Scan Products → Payment → Print Receipt
```

**Admin:**

```
Login → Dashboard → Manage (Products/Users) → Reports
```

## 🐛 Known Issues (Safe)

**VSCode Linter Warnings (False Positives):**

-   `admin/dashboard.blade.php` line 187: Blade `{!! json_encode() !!}` syntax
-   `customer/cart.blade.php` lines 40, 45, 47: Blade in onclick attributes

✅ **Code berfungsi sempurna di browser, hanya linter yang tidak recognize Blade syntax**

## 🚀 Production Deployment

```bash
# 1. Optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer install --optimize-autoloader --no-dev

# 2. Build assets
npm run build

# 3. Set environment
APP_ENV=production
APP_DEBUG=false
```

See **[DEPLOYMENT.md](DEPLOYMENT.md)** for full guide.

## 📚 Documentation

-   **[DEPLOYMENT.md](DEPLOYMENT.md)** - Production deployment guide
-   **[CUSTOMER_FEATURES.md](CUSTOMER_FEATURES.md)** - Customer features detail
-   **Database Diagram** - See migrations folder

## 🧪 Testing

```bash
# Start dev server
php artisan serve

# Watch assets
npm run dev

# Clear caches
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

## 📊 Routes Summary

-   **Admin**: 20+ routes (dashboard, products, users, reports)
-   **Kasir**: 8 routes (dashboard, POS, transactions)
-   **Customer**: 12 routes (dashboard, products, cart, checkout, orders)

See all routes:

```bash
php artisan route:list
```

## 🌐 Browser Support

-   ✅ Chrome/Edge (Latest)
-   ✅ Firefox (Latest)
-   ✅ Safari (Latest)
-   ✅ Mobile browsers (iOS Safari, Chrome Mobile)

## 📞 Support

For issues:

-   Check logs: `storage/logs/laravel.log`
-   Run diagnostics: `php artisan about`
-   Check routes: `php artisan route:list`

## 📄 License

Proprietary - All rights reserved © 2025 ZA-POS

---

**Made with ❤️ using Laravel & Tailwind CSS**

**ZA-POS v1.0.0** - Modern Point of Sale Solution
