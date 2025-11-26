# 🧪 Testing Guide - ZA-POS

## Quick Start Testing

### 1. Access the Application

Open your browser and navigate to:

```
http://localhost/za-pos
```

### 2. Test Welcome Page

✅ **Expected Results:**

-   Black gradient background
-   Pink decorative blurs (#FF9BD2, #D63484)
-   ZA-POS logo displayed (no animation)
-   Favicon visible in browser tab
-   Three role cards: Admin, Kasir (pink gradient), Customer (disabled)

### 3. Test Login Pages

#### Admin Login

```
URL: http://localhost/za-pos/login?role=admin
Credentials:
- Email: admin@zapos.com
- Password: admin123
```

**Expected:**

-   Split screen layout (branding left, form right)
-   Pink gradient "Login Administrator" badge with 👨‍💼 icon
-   Black gradient left side with pink decorative blurs
-   Pink buttons and focus states
-   Redirects to `/admin/dashboard` after login

#### Kasir Login

```
URL: http://localhost/za-pos/login?role=cashier
Credentials:
- Email: kasir1@zapos.com
- Password: kasir123
```

**Expected:**

-   "Login Kasir" badge with 💳 icon
-   Same beautiful design
-   Redirects to `/cashier/dashboard` (POS page)

### 4. Test Register Pages

#### Access Register

```
URL: http://localhost/za-pos/register?role=cashier
```

**Expected:**

-   Split screen design matching login
-   "Daftar Kasir" badge
-   Form fields: Name, Email, Password, Confirm Password
-   Link to login preserves role parameter

### 5. Test Admin Dashboard

**After logging in as admin, verify:**

-   [x] Statistics cards display correctly
-   [x] Sales chart loads with data
-   [x] Top products table shows items
-   [x] Recent transactions visible
-   [x] Pink theme colors throughout
-   [x] Sidebar navigation works

### 6. Test Category Management

**Navigate to:** `/admin/categories`

**Test Actions:**

1. Click "Tambah Kategori" button
    - Modal opens
    - Form has name and description fields
2. Click "Edit" on any category
    - Modal opens with existing data populated
    - Data attributes working (no console errors)
3. Click background to close modal
    - Modal closes properly

### 7. Test POS Interface

**Navigate to:** `/cashier/pos`

**Test Actions:**

1. **Category Filtering**

    - Click "Semua" - shows all products
    - Click category tabs - filters products
    - No JavaScript errors in console

2. **Add to Cart**

    - Click product card
    - Product appears in cart (right sidebar)
    - Quantity updates if clicked again
    - Price calculations correct

3. **Cart Operations**

    - Increase/decrease quantity with +/- buttons
    - Remove item from cart
    - Cart totals update automatically

4. **Checkout**
    - Click "Bayar" button
    - Payment modal opens
    - Select payment method (Cash, Debit, QRIS, Transfer)
    - Enter payment amount
    - Calculate change correctly
    - Process transaction

## Browser Console Checks

### No Errors Expected

Open DevTools (F12) → Console tab

✅ **Should NOT see:**

-   "Uncaught TypeError"
-   "Uncaught ReferenceError"
-   Missing resource errors (404)
-   Failed to fetch errors

✅ **Acceptable:**

-   VSCode Blade linting warnings (these are editor-only, not runtime)

## Database Verification

### After Testing Transactions

```sql
-- Check transactions were created
SELECT * FROM transactions ORDER BY created_at DESC LIMIT 5;

-- Check transaction details
SELECT td.*, p.name
FROM transaction_details td
JOIN products p ON td.product_id = p.id
WHERE td.transaction_id = 1; -- Replace with actual ID

-- Verify stock deductions
SELECT id, name, stock FROM products WHERE stock < 20;
```

## Common Issues & Solutions

### Issue: Logo/Favicon Not Showing

**Solution:**

```bash
# Ensure image exists
ls public/images/ZA-POS.png

# Clear browser cache (Ctrl + Shift + Delete)
```

### Issue: Routes Not Working

**Solution:**

```bash
# Clear route cache
php artisan route:clear
php artisan route:cache

# Check routes
php artisan route:list
```

### Issue: Styles Not Applying

**Solution:**

```bash
# Rebuild Tailwind CSS
npm run dev
# or for production
npm run build
```

### Issue: Session/Auth Problems

**Solution:**

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## Performance Checks

### Page Load Times

-   Welcome page: < 1 second
-   Dashboard: < 2 seconds (with charts)
-   POS page: < 1.5 seconds

### Responsive Design

Test on these breakpoints:

-   📱 Mobile: 375px width
-   📱 Tablet: 768px width
-   💻 Desktop: 1920px width

**Expected:**

-   All pages are responsive
-   POS layout adapts (stacked on mobile)
-   Sidebar collapses on mobile
-   Forms remain usable

## Feature Checklist

### ✅ Completed Features

-   [x] Welcome page with role selection
-   [x] Favicon on all pages
-   [x] Role-based login pages
-   [x] Role-based register pages
-   [x] Black-pink theme (#D63484, #FF9BD2)
-   [x] Admin dashboard with statistics
-   [x] Category management with modal
-   [x] Product management grid
-   [x] POS interface with cart
-   [x] Payment processing
-   [x] Role-based redirects

### 🎯 Testing Priority

1. **Critical:** Login/Register functionality
2. **Critical:** POS cart and checkout
3. **High:** Category CRUD operations
4. **High:** Dashboard data display
5. **Medium:** Responsive design
6. **Low:** Visual polish

## Test User Accounts

```php
// Default seeded users
Admin:
- Email: admin@zapos.com
- Password: admin123
- Role: admin

Kasir 1:
- Email: kasir1@zapos.com
- Password: kasir123
- Role: cashier

Kasir 2:
- Email: kasir2@zapos.com
- Password: kasir123
- Role: cashier
```

## Success Criteria

### ✅ All Tests Pass When:

1. No JavaScript console errors
2. All pages load successfully
3. Authentication redirects work correctly
4. POS cart operations functional
5. Category edit modal works without errors
6. Charts display on dashboard
7. Theme colors match specification (#D63484, #FF9BD2)
8. Favicon appears in all pages
9. Responsive design works on mobile

---

**Happy Testing! 🚀**

For issues, check the CHANGELOG.md for implementation details.
