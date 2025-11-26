# 🛍️ ZA-POS - Point of Sale System

## 📋 Dokumentasi Sistem

### 🎨 Tema Warna

-   **Primary Pink**: `#D63484`
-   **Light Pink**: `#FF9BD2`
-   **Dark Background**: `#1a1a1a` - `#2d2d2d`
-   **Theme**: Modern Black-Soft Pink dengan gradient effects

---

## 🔐 User Credentials

### Administrator

-   **Email**: admin@zapos.com
-   **Password**: admin123
-   **Access**: Full system access

### Kasir 1

-   **Email**: kasir1@zapos.com
-   **Password**: kasir123
-   **Access**: POS dan Transaction History

### Kasir 2

-   **Email**: kasir2@zapos.com
-   **Password**: kasir123
-   **Access**: POS dan Transaction History

---

## 🚀 Fitur Lengkap

### A. ADMINISTRATOR DASHBOARD

#### ✅ 1. Dashboard Overview

-   **Statistik Cards**:
    -   Total Penjualan Hari Ini
    -   Produk Terjual Hari Ini
    -   Total Produk & Stok Menipis
    -   Total Kasir Aktif
-   **Grafik Penjualan Bulanan** (Chart.js)
-   **Produk Terlaris** (Top 5)
-   **Transaksi Terbaru** (10 terakhir)

#### ✅ 2. Manajemen Produk (CRUD)

**Route**: `/admin/products`
**Features**:

-   ✅ Grid view dengan card design
-   ✅ Upload gambar produk
-   ✅ Generate barcode otomatis (Format: PRD{YYYYMMDD}{####})
-   ✅ Stock management dengan alert stok minimum
-   ✅ Filter by kategori
-   ✅ Filter stok (menipis/habis)
-   ✅ Search by nama/barcode
-   ✅ Badge stok menipis
-   ✅ Pagination

**Database Fields**:

```
- category_id
- name
- barcode (unique, auto-generated)
- price
- stock
- min_stock (trigger alert)
- image
- description
```

#### ✅ 3. Manajemen Kategori (CRUD)

**Route**: `/admin/categories`
**Features**:

-   ✅ CRUD Operations
-   ✅ Product count per category
-   ✅ Validation: cannot delete category with products

#### ✅ 4. Manajemen User/Kasir

**Route**: `/admin/users`
**Features**:

-   ✅ CRUD kasir accounts
-   ✅ Reset password
-   ✅ Aktivasi/deaktivasi akun
-   ✅ Role-based access control

#### ✅ 5. Laporan & Analytics

**Route**: `/admin/reports`
**Features**:

-   ✅ Laporan penjualan (harian, mingguan, bulanan)
-   ✅ Filter by tanggal
-   ✅ Produk terlaris
-   ✅ Grafik penjualan
-   ✅ Export PDF
-   ✅ Export Excel
-   ✅ Laporan stok produk

#### ✅ 6. Pengaturan Sistem

**Route**: `/admin/settings`
**Features**:

-   ✅ Info toko (nama, alamat, telepon)
-   ✅ Upload logo toko
-   ✅ Konfigurasi struk (footer, note)
-   ✅ Setting pajak/PPN (%)

---

### B. KASIR DASHBOARD (POS Interface)

#### ✅ 1. Point of Sale Interface

**Route**: `/cashier/pos`
**Layout**: Fullscreen split (60% Products | 40% Cart)

**Left Side - Product Area**:

-   ✅ Search bar + barcode scanner input
-   ✅ Category filter tabs
-   ✅ Product grid dengan gambar
-   ✅ Quick add to cart (click product)
-   ✅ Real-time stock display
-   ✅ Low stock badge

**Right Side - Cart Area**:

-   ✅ Keranjang belanja real-time
-   ✅ Add/remove items
-   ✅ Quantity controls (+/-)
-   ✅ Auto-calculate subtotal per item
-   ✅ Discount input (%)
-   ✅ Tax calculation (auto)
-   ✅ Grand total display
-   ✅ Clear cart button

#### ✅ 2. Payment Processing

**Features**:

-   ✅ Multi payment methods:
    -   Cash
    -   Debit Card
    -   Credit Card
    -   E-Wallet
-   ✅ Quick amount buttons (50K, 100K, 200K)
-   ✅ Calculate change automatically
-   ✅ Payment validation
-   ✅ Generate transaction code (Format: TRX-{YYYYMMDD}-{####})

#### ✅ 3. Transaction Management

**Features**:

-   ✅ Print/download receipt (PDF)
-   ✅ Transaction history
-   ✅ View transaction details
-   ✅ Stock deduction automatic

---

## 📊 Database Schema

### Tables Created:

1. **users** - User accounts with roles
2. **categories** - Product categories
3. **products** - Product master data
4. **transactions** - Transaction headers
5. **transaction_details** - Transaction line items
6. **settings** - System settings

### Relationships:

```
Category -> hasMany -> Products
Product -> belongsTo -> Category
Product -> hasMany -> TransactionDetails
Transaction -> belongsTo -> User
Transaction -> hasMany -> TransactionDetails
TransactionDetail -> belongsTo -> Transaction
TransactionDetail -> belongsTo -> Product
```

---

## 🎯 Routing Structure

### Public Routes

```
GET  /                      - Landing page (welcome)
```

### Auth Routes (Laravel Breeze)

```
GET  /login                 - Login page
POST /login                 - Login process
POST /logout                - Logout
GET  /register              - Register (if enabled)
```

### Admin Routes (Middleware: auth, role:admin)

```
GET  /admin/dashboard                  - Dashboard overview
GET  /admin/products                   - Product list
GET  /admin/products/create            - Create product form
POST /admin/products                   - Store product
GET  /admin/products/{id}/edit         - Edit product form
PUT  /admin/products/{id}              - Update product
DELETE /admin/products/{id}            - Delete product

GET  /admin/categories                 - Category list
POST /admin/categories                 - Store category
PUT  /admin/categories/{id}            - Update category
DELETE /admin/categories/{id}          - Delete category

GET  /admin/users                      - User list
POST /admin/users                      - Create user
PUT  /admin/users/{id}                 - Update user
DELETE /admin/users/{id}               - Delete user
PATCH /admin/users/{id}/toggle-status  - Toggle user status

GET  /admin/reports                    - Reports dashboard
GET  /admin/reports/sales              - Sales report
GET  /admin/reports/export-pdf         - Export PDF
GET  /admin/reports/export-excel       - Export Excel

GET  /admin/settings                   - Settings page
PUT  /admin/settings                   - Update settings
```

### Cashier Routes (Middleware: auth, role:cashier)

```
GET  /cashier/dashboard                - Cashier dashboard
GET  /cashier/pos                      - POS interface
POST /cashier/pos/scan                 - Scan barcode API
POST /cashier/pos/checkout             - Process payment
GET  /cashier/pos/receipt/{id}         - View/print receipt
GET  /cashier/transactions             - Transaction history
GET  /cashier/transactions/{id}        - Transaction detail
```

---

## 🎨 UI/UX Features

### Design Elements:

-   ✅ Responsive design (mobile, tablet, desktop)
-   ✅ Modern gradient backgrounds
-   ✅ Smooth animations & transitions
-   ✅ Hover effects on cards
-   ✅ Icon integration (Font Awesome 6)
-   ✅ Toast notifications
-   ✅ Modal dialogs
-   ✅ Loading states
-   ✅ Custom scrollbars
-   ✅ Glassmorphism effects

### Color Usage:

-   **Pink Gradient**: Buttons, headers, active states
-   **Dark Background**: Sidebar, POS cart area
-   **White Cards**: Content areas with shadows
-   **Status Colors**:
    -   Green: Success, in stock
    -   Red: Error, low stock, delete
    -   Blue: Info, edit actions
    -   Yellow: Warning

---

## 📱 Responsive Breakpoints

```css
sm: 640px   - Mobile landscape
md: 768px   - Tablet
lg: 1024px  - Desktop
xl: 1280px  - Large desktop
```

---

## 🔧 Technical Stack

### Backend:

-   **Framework**: Laravel 10.x
-   **PHP**: 8.1+
-   **Database**: MySQL 8.0
-   **Authentication**: Laravel Breeze

### Frontend:

-   **CSS Framework**: Tailwind CSS 3.x
-   **Icons**: Font Awesome 6
-   **Charts**: Chart.js
-   **Build Tool**: Vite

### JavaScript:

-   **Vanilla JavaScript** for POS interactions
-   **Fetch API** for AJAX requests
-   **LocalStorage** for cart persistence (optional)

---

## 📦 Installation & Setup

### 1. Clone & Install

```bash
composer install
npm install
```

### 2. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Configure Database (.env)

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=za_pos
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Run Migrations & Seeders

```bash
php artisan migrate
php artisan db:seed
```

### 5. Create Storage Link

```bash
php artisan storage:link
```

### 6. Start Development Server

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server
npm run dev
```

---

## 🌐 Access URLs

-   **Landing Page**: http://localhost:8000
-   **Admin Panel**: http://localhost:8000/admin/dashboard
-   **Kasir POS**: http://localhost:8000/cashier/pos
-   **Login**: http://localhost:8000/login

---

## ✨ Key Features Implemented

### ✅ Administrator Features:

1. ✅ Dashboard dengan statistik real-time
2. ✅ CRUD Produk dengan upload gambar
3. ✅ Barcode generator otomatis
4. ✅ Stock management & alert
5. ✅ CRUD Kategori
6. ✅ CRUD User/Kasir
7. ✅ Laporan penjualan dengan filter
8. ✅ Export PDF & Excel
9. ✅ Pengaturan sistem & toko
10. ✅ Setting pajak/PPN

### ✅ Kasir Features:

1. ✅ POS interface fullscreen
2. ✅ Barcode scanner support
3. ✅ Search produk
4. ✅ Filter by kategori
5. ✅ Real-time cart
6. ✅ Multi payment method
7. ✅ Auto calculate tax & discount
8. ✅ Payment change calculator
9. ✅ Generate receipt
10. ✅ Transaction history

---

## 🎯 Next Steps (Optional Enhancements)

### Future Features:

-   [ ] Print receipt ke thermal printer
-   [ ] Export laporan PDF/Excel
-   [ ] Customer loyalty system
-   [ ] Barcode scanning dengan kamera
-   [ ] Stock opname
-   [ ] Purchase order system
-   [ ] Supplier management
-   [ ] Multi-store support
-   [ ] Mobile app (PWA)
-   [ ] Real-time notifications

---

## 📞 Support & Credits

**Developed with ❤️ for ZA-POS**

-   Framework: Laravel & Tailwind CSS
-   Design: Custom Pink-Black Theme
-   Icons: Font Awesome
-   Charts: Chart.js

---

## 🔒 Security Notes

1. ✅ Role-based access control (RoleMiddleware)
2. ✅ CSRF protection on all forms
3. ✅ Password hashing (bcrypt)
4. ✅ Input validation
5. ✅ SQL injection prevention (Eloquent ORM)
6. ✅ XSS protection (Blade escaping)

---

## 📝 License

This project is created for educational and commercial purposes.
All rights reserved © 2025 ZA-POS
