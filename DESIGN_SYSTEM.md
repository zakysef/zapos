# 🎨 Final Design System - ZA-POS

## Color Palette (Updated)

### Primary Colors

```css
--pink-darkest: #ac1754; /* Primary dark pink */
--pink-medium: #e53888; /* Primary medium pink */
--pink-light: #f37199; /* Primary light pink */
--pink-lightest: #f7a8c4; /* Accent light pink */

--dark-bg-1: #1a1a1a; /* Dark background start */
--dark-bg-2: #2d2d2d; /* Dark background end */
```

### Gradients

```css
/* Main Pink Gradient */
.gradient-pink {
    background: linear-gradient(135deg, #ac1754 0%, #e53888 50%, #f37199 100%);
}

/* Light Pink Gradient */
.gradient-pink-light {
    background: linear-gradient(135deg, #e53888 0%, #f37199 50%, #f7a8c4 100%);
}

/* Dark Gradient */
.gradient-dark {
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
}
```

---

## Typography

### Font Family

```css
font-family: 'Poppins', sans-serif;

/* Weights Available */
- 300 (Light)
- 400 (Regular)
- 500 (Medium)
- 600 (Semi-Bold)
- 700 (Bold)
- 800 (Extra-Bold)
```

---

## Icon System

### Bootstrap Icons

**CDN:**

```html
<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"
/>
```

**Usage Examples:**

```html
<!-- Shield Lock -->
<i class="bi bi-shield-lock-fill"></i>

<!-- Cash Register -->
<i class="bi bi-cash-register"></i>

<!-- Person Circle -->
<i class="bi bi-person-circle"></i>

<!-- Cart Check -->
<i class="bi bi-cart-check-fill"></i>

<!-- Box Seam -->
<i class="bi bi-box-seam-fill"></i>

<!-- Graph -->
<i class="bi bi-graph-up"></i>

<!-- Check Circle -->
<i class="bi bi-check-circle-fill"></i>
```

---

## Role System - Point of Sale

### 1. Administrator

**Icon:** `bi-shield-lock-fill`  
**Color:** Pink Gradient (AC1754 → E53888 → F37199)

**Fungsi:**

-   ✅ CRUD Produk (Create, Read, Update, Delete)
-   ✅ CRUD User Management
-   ✅ Kelola seluruh sistem
-   ✅ Download laporan penjualan lengkap
-   ✅ Lihat statistik dan analytics
-   ✅ Manajemen kategori produk
-   ✅ Setting sistem

**Routes:**

```php
route('login', ['role' => 'admin'])
```

---

### 2. Kasir (Cashier)

**Icon:** `bi-cash-register`  
**Color:** Pink Light Gradient (E53888 → F37199 → F7A8C4)

**Fungsi:**

-   ✅ Proses transaksi dengan customer
-   ✅ Scan barcode produk
-   ✅ Kelola keranjang belanja
-   ✅ Multi-payment (Cash, Debit, QRIS, Transfer)
-   ✅ Cetak struk transaksi
-   ✅ Download laporan produk
-   ✅ Download laporan penjualan
-   ✅ Lihat riwayat transaksi

**Routes:**

```php
route('login', ['role' => 'cashier'])
route('cashier.dashboard') // POS Interface
```

---

### 3. Customer

**Icon:** `bi-person-circle`  
**Color:** Pink Gradient (AC1754 → E53888 → F37199)

**Fungsi:**

-   ✅ Lihat katalog produk
-   ✅ Tambah produk ke keranjang
-   ✅ Lakukan transaksi pembelian
-   ✅ Lihat riwayat transaksi
-   ✅ Cek status pembelian
-   ✅ Register akun baru

**Routes:**

```php
route('login', ['role' => 'customer'])
route('register', ['role' => 'customer'])
route('customer.dashboard') // Customer Portal
```

---

## Component Styling

### Login Cards

```css
.login-card {
    /* Base */
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    border-radius: 1.5rem; /* rounded-3xl */
    padding: 2.5rem; /* p-10 */
    border: 2px solid transparent;

    /* Animation */
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.login-card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 25px 50px rgba(172, 23, 84, 0.3);
    border-color: #e53888;
}
```

### Feature Cards

```css
.feature-card {
    background: white;
    border-radius: 1rem;
    padding: 2rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(172, 23, 84, 0.15);
}
```

### Buttons

```css
/* Primary Button */
.btn-primary {
    background: linear-gradient(135deg, #ac1754 0%, #e53888 50%, #f37199 100%);
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 0.75rem;
    font-weight: 600;
    transition: opacity 0.3s;
}

.btn-primary:hover {
    opacity: 0.9;
}

/* Secondary Button */
.btn-secondary {
    background: transparent;
    border: 2px solid #e53888;
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 0.75rem;
    font-weight: 600;
}

.btn-secondary:hover {
    background: rgba(255, 255, 255, 0.1);
}
```

---

## Page Sections

### 1. Navbar

-   Fixed top position
-   Backdrop blur effect
-   Logo + brand name
-   Navigation links (Beranda, Fitur, Keunggulan)
-   CTA button "Masuk"

### 2. Hero Section

-   Full-screen height
-   Dark gradient background
-   3 decorative blurs (pink colors)
-   Grid 2 columns (content + illustration)
-   2 CTA buttons
-   4 feature preview cards

### 3. Features Section

-   3 columns grid
-   Gradient icon circles
-   Checklist with colored icons
-   White cards with hover effect

### 4. Benefits Section

-   2 columns grid
-   3 benefit items dengan gradient icons
-   Statistics showcase (4 stats)
-   Pink gradient background for stats

### 5. Login Section

-   3 role cards
-   Administrator, Kasir, Customer
-   Detailed descriptions
-   Login + Register buttons
-   Dark cards dengan pink gradient icons

### 6. Footer

-   4 columns
-   Brand info, Produk, Support, Contact
-   Bootstrap Icons dengan colors
-   Copyright notice

---

## Responsive Breakpoints

```css
/* Mobile First */
Default: 1 column layout

/* Tablet - md: (768px) */
md:grid-cols-2
md:grid-cols-3

/* Desktop - lg: (1024px) */
lg:grid-cols-4

/* Wide - xl: (1280px) */
max-width: 6xl (1152px container)
```

---

## Animation & Transitions

### Hover Effects

```css
/* Cards */
transform: translateY(-10px) scale(1.02);
box-shadow: 0 25px 50px rgba(172, 23, 84, 0.3);

/* Buttons */
opacity: 0.9;

/* Links */
color: white; /* from gray-300 */
```

### Smooth Scroll

```css
html {
    scroll-behavior: smooth;
}
```

### Navbar Scroll Effect

```javascript
window.addEventListener("scroll", function () {
    if (window.scrollY > 50) {
        navbar.classList.add("shadow-lg");
    } else {
        navbar.classList.remove("shadow-lg");
    }
});
```

---

## Usage Examples

### Hero Section CTA

```html
<a
    href="#login"
    class="gradient-pink px-8 py-4 rounded-lg font-semibold text-white"
>
    Mulai Sekarang
</a>
```

### Feature Icon Circle

```html
<div
    class="w-16 h-16 rounded-full flex items-center justify-center gradient-pink"
>
    <i class="bi bi-cart-check-fill text-3xl text-white"></i>
</div>
```

### Checklist Item

```html
<li class="flex items-center gap-2">
    <i class="bi bi-check-circle-fill" style="color: #AC1754;"></i>
    <span>Feature description</span>
</li>
```

### Login Card

```html
<div class="login-card gradient-dark rounded-3xl p-10 text-center shadow-xl">
    <div class="w-20 h-20 rounded-full mx-auto mb-6 gradient-pink">
        <i class="bi bi-shield-lock-fill text-4xl text-white"></i>
    </div>
    <h3 class="text-2xl font-bold text-white mb-3">Administrator</h3>
    <p class="text-gray-300 mb-8">Description...</p>
    <a href="#" class="gradient-pink ...">Login</a>
</div>
```

---

## Key Improvements

### ✅ Correct Role Names

-   ❌ Admin Access, Librarian, Student
-   ✅ **Administrator, Kasir, Customer**

### ✅ Correct Descriptions

-   Administrator: CRUD produk & user, download laporan
-   Kasir: Proses transaksi, download laporan
-   Customer: Lihat produk, keranjang, riwayat

### ✅ Font Changed

-   ❌ Inter
-   ✅ **Poppins** (Google Fonts)

### ✅ Icons Changed

-   ❌ Font Awesome
-   ✅ **Bootstrap Icons** 1.11.1

### ✅ Colors Updated

-   ❌ #D63484, #FF9BD2
-   ✅ **#AC1754, #E53888, #F37199, #F7A8C4**

### ✅ Enhanced Animations

-   Cubic bezier transitions
-   Scale transform on hover
-   Stronger shadow effects

---

**Last Updated:** October 22, 2025  
**Version:** 3.0.0 - POS System Edition  
**Status:** ✅ PRODUCTION READY
