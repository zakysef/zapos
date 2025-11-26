# 🚀 Quick Reference: Pending Orders System

## 🎯 Fungsi-Fungsi Penting

### JavaScript Functions

#### 1. View Order Detail

```javascript
function viewOrderDetail(orderId)
```

**Deskripsi**: Menampilkan detail lengkap pesanan dalam modal  
**Parameter**: `orderId` (integer)  
**Modal**: `orderDetailModal`

---

#### 2. Confirm Payment

```javascript
function confirmPayment(orderId, paymentMethod, totalAmount)
```

**Deskripsi**: Membuka modal konfirmasi pembayaran  
**Parameters**:

-   `orderId` (integer)
-   `paymentMethod` (string): 'cash', 'debit', 'credit'
-   `totalAmount` (float)

**Modal**: `confirmPaymentModal`

**Features**:

-   ✅ Auto-detect payment method
-   ✅ Show cash section untuk tunai
-   ✅ Show non-cash section untuk transfer/kartu
-   ✅ Real-time change calculator

---

#### 3. Cancel Order

```javascript
function cancelOrder(orderId)
```

**Deskripsi**: Membuka modal konfirmasi pembatalan  
**Parameter**: `orderId` (integer)  
**Modal**: `cancelOrderModal`

**Warning**: Stok produk akan dikembalikan

---

#### 4. Calculate Change

```javascript
function calculateChange()
```

**Deskripsi**: Menghitung kembalian secara real-time  
**Trigger**: Input event pada `paidAmount`  
**Auto-update**: `changeAmount` field

---

#### 5. Close Modal

```javascript
function closeModal(modalId)
```

**Deskripsi**: Menutup modal berdasarkan ID  
**Parameter**: `modalId` (string)

**Shortcut**: ESC key untuk close semua modal

---

#### 6. Format Number

```javascript
function formatNumber(num)
```

**Deskripsi**: Format angka ke format Indonesia (1.000.000)  
**Parameter**: `num` (integer/float)  
**Return**: String (formatted)

---

## 🎨 CSS Classes Reference

### Custom Animations

```css
.animate-pulse-slow    /* Pulsing lambat (3s) */
/* Pulsing lambat (3s) */
.animate-fade-in       /* Fade in dari atas */
.animate-bounce; /* Bouncing effect */
```

### Color Schemes

```css
/* Gradients */
.bg-gradient-to-r.from-yellow-400.via-orange-400.to-red-400  /* Warning */
.bg-gradient-to-r.from-green-500.to-emerald-600             /* Success */
.bg-gradient-to-r.from-blue-500.to-purple-600               /* Info */
.bg-gradient-to-r.from-red-500.to-pink-600                  /* Danger */

/* Hover States */
.hover:bg-yellow-50     /* Subtle yellow */
.hover:bg-blue-600      /* Darker blue */
.hover:shadow-xl        /* Larger shadow */
.hover:scale-110        /* Scale up 10% */
.hover:translate-x-1    /* Move right 1 unit */
```

---

## 📋 Modal Structure

### Order Detail Modal

```html
<div id="orderDetailModal">
    <!-- Header: Blue gradient -->
    <!-- Content: Order info + Products table -->
    <!-- Footer: Action buttons -->
</div>
```

**Content Sections**:

1. Order Information (left)
2. Payment Details (right)
3. Products Table
4. Action Buttons

---

### Confirm Payment Modal

```html
<div id="confirmPaymentModal">
    <!-- Header: Green gradient -->
    <!-- Form: Payment details -->
    <!-- Footer: Submit buttons -->
</div>
```

**Sections**:

-   Cash Payment (show for 'cash' method)
    -   Total Amount (readonly)
    -   Paid Amount (input)
    -   Change Amount (auto-calculated)
-   Non-Cash Payment (show for other methods)
    -   Total Amount (readonly)
    -   Info message

---

### Cancel Order Modal

```html
<div id="cancelOrderModal">
    <!-- Header: Red gradient -->
    <!-- Body: Warning message -->
    <!-- Footer: Confirmation buttons -->
</div>
```

---

## 🔄 Data Flow

### 1. View Order

```
Click "Lihat" → viewOrderDetail() → Find order in ordersData
→ Generate HTML → Show modal
```

### 2. Confirm Payment

```
Click "Konfirmasi" → confirmPayment() → Check payment method
→ Show appropriate section → Submit form to backend
```

### 3. Cancel Order

```
Click "Batalkan" → cancelOrder() → Show confirmation
→ Submit to backend → Restore stock
```

---

## 🎯 Backend Endpoints

### Confirm Payment

```
POST /admin/pending-orders/{id}/confirm
Data: paid_amount (for cash payments)
```

### Cancel Order

```
POST /admin/pending-orders/{id}/cancel
```

---

## 📊 Payment Method Mapping

```javascript
const paymentBadges = {
    cash: {
        color: "green",
        icon: "money-bill-wave",
        label: "Tunai",
    },
    debit: {
        color: "blue",
        icon: "university",
        label: "Transfer",
    },
    credit: {
        color: "purple",
        icon: "credit-card",
        label: "Kartu",
    },
};
```

---

## ⚙️ Configuration

### Pagination

```php
$pendingOrders->total()  // Total items
$pendingOrders->count()  // Items on current page
$pendingOrders->links()  // Pagination links
```

### Session Messages

```php
session('success')  // Green alert
session('error')    // Red alert
```

---

## 🐛 Troubleshooting

### Modal tidak muncul?

✅ Check: `ordersData` sudah loaded?  
✅ Check: Modal ID sudah benar?  
✅ Check: JavaScript errors di console?

### Kembalian tidak dihitung?

✅ Check: `paidAmount` input event listener?  
✅ Check: `calculateChange()` function?  
✅ Check: Format number sudah benar?

### Animasi tidak smooth?

✅ Run: `npm run build` untuk compile Tailwind  
✅ Check: Custom CSS sudah di-load?  
✅ Check: Browser support untuk transitions?

---

## 📱 Responsive Breakpoints

```css
sm:  640px   /* Mobile landscape */
md:  768px   /* Tablet */
lg:  1024px  /* Desktop */
xl:  1280px  /* Large desktop */
2xl: 1536px  /* Extra large */
```

---

## 🎨 Icon Library

**FontAwesome Icons Used**:

```
fa-credit-card     /* Payment */
fa-clock           /* Pending */
fa-eye             /* View */
fa-check-circle    /* Confirm */
fa-times-circle    /* Cancel */
fa-money-bill-wave /* Cash */
fa-university      /* Transfer */
fa-wallet          /* E-wallet */
fa-spinner fa-spin /* Loading */
fa-exclamation-triangle /* Warning */
```

---

## 🔒 Security Checklist

✅ CSRF token di semua form  
✅ Input validation  
✅ XSS protection (Blade escaping)  
✅ Authorization middleware  
✅ SQL injection prevention (Eloquent)

---

## 📝 Code Examples

### Add New Payment Method

```php
// In blade template
@php
    $paymentBadges = [
        'cash' => [...],
        'qris' => [  // NEW
            'color' => 'indigo',
            'icon' => 'qrcode',
            'label' => 'QRIS'
        ]
    ];
@endphp
```

### Custom Modal Content

```javascript
function showCustomModal(data) {
    const content = `
        <div class="space-y-4">
            ${data
                .map(
                    (item) => `
                <div>${item.name}</div>
            `
                )
                .join("")}
        </div>
    `;
    document.getElementById("modalContent").innerHTML = content;
    document.getElementById("customModal").classList.remove("hidden");
}
```

---

## 🚀 Deployment Checklist

-   [ ] Run `npm run build` untuk production CSS
-   [ ] Clear cache: `php artisan cache:clear`
-   [ ] Test semua modal
-   [ ] Test payment confirmation
-   [ ] Test order cancellation
-   [ ] Test responsive di mobile
-   [ ] Check console untuk errors
-   [ ] Test keyboard shortcuts
-   [ ] Verify pagination works

---

**Quick Help**: Baca `PENDING_ORDERS_OPTIMIZATION_REPORT.md` untuk detail lengkap!
