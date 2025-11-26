# 🛒 ZA-POS System - Complete Guide

## 📱 How to Use the System

### 1. 🎯 **Barcode Scanner for Cashier**

#### **Do You Need a Scanner Machine?**

**No, you have TWO options:**

#### **Option A: Physical Barcode Scanner (Recommended for Production)**

-   **Yes**, you can use a physical USB/Bluetooth barcode scanner
-   The scanner acts like a keyboard - it types the barcode and presses ENTER
-   The system automatically detects the product when barcode is scanned
-   **How it works:**
    1. Plugin USB barcode scanner to your computer
    2. Click on the barcode input field in POS
    3. Scan the product barcode
    4. Product automatically added to cart!

#### **Option B: Manual Entry (For Testing/Demo)**

-   You can manually type the barcode in the search field
-   Press ENTER after typing the barcode
-   The system will search and add the product to cart

#### **Barcode Format in Database:**

All products in your seed data have barcodes like:

-   `BRG001`, `BRG002`, `BRG003`... for Makanan
-   `BRG008`, `BRG009`... for Minuman
-   `BRG013`, `BRG014`... for Elektronik
-   etc.

**Example Products with Barcodes:**
| Product | Barcode | Category |
|---------|---------|----------|
| Indomie Goreng | BRG001 | Makanan |
| Aqua 600ml | BRG008 | Minuman |
| Kabel USB Type-C | BRG013 | Elektronik |
| Masker Kesehatan | BRG018 | Kesehatan |

---

### 2. 💰 **Cashier POS Flow**

#### **Step-by-Step Transaction Process:**

1. **Login as Cashier**

    - Email: `kasir1@zapos.com` or `kasir2@zapos.com`
    - Password: `kasir123`
    - Click "Login" → automatically redirected to Cashier Dashboard

2. **Open POS**

    - Click "Buka POS" button on dashboard
    - You'll see the POS interface with:
        - Product grid (left side)
        - Shopping cart (right side)
        - Barcode scanner input field at top

3. **Add Products to Cart**

    **Method 1: Click Product Card**

    - Browse products in the grid
    - Click any product card
    - Product added to cart with quantity 1
    - Click again to increase quantity

    **Method 2: Scan/Type Barcode**

    - Click the barcode input field
    - Scan with physical scanner OR type barcode manually (e.g., `BRG001`)
    - Press ENTER
    - Product automatically added to cart

    **Method 3: Use Category Filter**

    - Click category tabs (Makanan, Minuman, etc.)
    - View only products from that category
    - Click product to add to cart

4. **Manage Cart**

    - View all items in the cart (right side)
    - Adjust quantity with +/- buttons
    - Remove items with trash icon
    - See real-time subtotal, discount, tax, and total

5. **Apply Discount (Optional)**

    - Find the "Diskon" field in cart summary
    - Enter percentage (e.g., 10 for 10% discount)
    - Total automatically recalculated

6. **Checkout Process**

    - Click "Bayar" button (green button at bottom)
    - Payment modal opens
    - **Choose Payment Method:**
        - 💵 **Cash (Tunai)**: Customer pays with physical money
        - 💳 **Debit Card**: Customer swipes debit card
        - 💳 **Credit Card**: Customer swipes credit card
        - 📱 **QRIS/E-Wallet**: Customer scans QR code (GoPay, OVO, DANA, etc.)

7. **Complete Payment (For Cash)**

    - Enter amount customer paid in "Jumlah Bayar" field
    - System calculates change automatically
    - If payment less than total → Error shown
    - If payment enough → Click "Proses Pembayaran"

8. **Transaction Complete**

    - Stock automatically deducted
    - Transaction saved to database
    - Receipt page shown
    - Print or email receipt
    - Cart cleared automatically

9. **View Transaction History**
    - Click "Riwayat" button at top
    - See all your transactions
    - Click any transaction to view details
    - See products sold, payment method, date/time

---

### 3. 🛍️ **Customer Checkout Flow**

#### **Step-by-Step for Customers:**

1. **Register/Login as Customer**

    - Go to welcome page → Click "Customer" login card
    - Or click "Register" to create new account
    - Email: `customer@zapos.com`, Password: `customer123` (test account)

2. **Browse Products**

    - Customer Dashboard shows featured products
    - Click "Produk" in navigation
    - Browse all available products
    - Filter by category
    - Search by name

3. **Add to Cart**

    - Click "Tambah ke Keranjang" on any product
    - Product added with quantity 1
    - Green notification shown
    - Can add multiple different products

4. **View Cart**

    - Click cart icon in navigation
    - See all items with images, names, prices
    - Adjust quantity with +/- buttons (min 1, max = stock)
    - Remove items with "Hapus" button
    - See total automatically calculated

5. **Proceed to Checkout**

    - Click "Lanjut Checkout" button
    - Redirected to checkout page
    - See customer info (name, email - auto-filled)
    - Review order items

6. **Select Payment Method**

    - 💵 **Tunai** (Cash): Pay at store counter
    - 🏦 **Transfer Bank**: Transfer to store account
    - 📱 **E-Wallet**: OVO, GoPay, DANA, etc.

7. **Place Order**

    - Click "Bayar Sekarang" button
    - Order created with status "Pending"
    - Stock reduced automatically
    - Cart cleared
    - Redirected to order details page

8. **View Order History**
    - Go to "Pesanan Saya" in navigation
    - See all your orders
    - Status badges:
        - 🟡 **Pending** (Yellow): Waiting for payment
        - 🟢 **Completed** (Green): Paid and processed
        - 🔴 **Cancelled** (Red): Order cancelled

---

## 🎨 **Icons Used**

All login cards and forms now use **Bootstrap Icons** (not emojis):

### **Login/Register Forms:**

-   **Administrator**: `<i class="bi bi-shield-lock-fill"></i>` 🛡️
-   **Kasir**: `<i class="bi bi-cash-coin"></i>` 💰
-   **Customer**: `<i class="bi bi-person-circle"></i>` 👤

### **Welcome Page Cards:**

-   **Administrator**: `<i class="bi bi-shield-lock-fill"></i>`
-   **Kasir**: `<i class="bi bi-cash-register"></i>`
-   **Customer**: `<i class="bi bi-person-circle"></i>`

### **Other Icons Throughout System:**

-   Cart: `bi-cart-check-fill`
-   Products: `bi-box-seam-fill`
-   Reports: `bi-graph-up-arrow`
-   Settings: `bi-gear-fill`
-   Cash: `bi-cash-coin`
-   Credit Card: `bi-credit-card-fill`
-   QRIS: `bi-phone`
-   Bank: `bi-bank`

---

## 🔐 **Test Credentials**

```
👨‍💼 Admin:
Email: admin@zapos.com
Password: admin123
Access: Full system control, CRUD all data, reports

💰 Cashier 1:
Email: kasir1@zapos.com
Password: kasir123
Access: POS, process transactions, view reports

💰 Cashier 2:
Email: kasir2@zapos.com
Password: kasir123
Access: POS, process transactions, view reports

👤 Customer:
Email: customer@zapos.com
Password: customer123
Access: Browse products, shopping cart, order history
```

---

## 🛠️ **System Features**

### **Admin Features (UC-A01, UC-A02, UC-A03)**

✅ Product Management (Create, Read, Update, Delete)
✅ Category Management (CRUD)
✅ User Management (CRUD, toggle active status)
✅ Sales Reports (daily, weekly, monthly)
✅ Transaction History (all cashiers)
✅ Store Settings (name, address, tax rate, logo)
✅ Dashboard Analytics (sales metrics, charts)

### **Cashier Features (UC-K01, UC-K02, UC-K03)**

✅ POS Interface (product grid, cart, barcode scanner)
✅ Multiple Payment Methods (cash, debit, credit, QRIS)
✅ Discount Application (percentage-based)
✅ Tax Calculation (automatic from settings)
✅ Stock Management (auto-deduct on sale)
✅ Receipt Generation (print/view)
✅ Transaction History (own transactions)
✅ Daily Sales Dashboard

### **Customer Features (UC-P01)**

✅ Product Browsing (with categories, search)
✅ Shopping Cart (add, update quantity, remove)
✅ Checkout Process (multiple payment methods)
✅ Order History (pending, completed, cancelled)
✅ Order Details View
✅ User Profile (view account info)

---

## 📊 **Database Schema**

### **Products Table:**

-   Has barcode field for scanner
-   Stock tracking
-   Minimum stock alerts
-   Category relationship
-   Image support

### **Transactions Table:**

-   `total_amount`: Final total (after discount + tax)
-   `paid_amount`: Amount customer paid
-   `change_amount`: Change given (cash only)
-   `payment_method`: cash, debit, credit, qris
-   `status`: pending, completed, cancelled

### **Transaction Details:**

-   Links transaction to products
-   Stores quantity, price at time of sale
-   Calculates subtotal per item

---

## 🚀 **Quick Start**

1. **Start Laragon** (MySQL + Apache)

2. **Access the system:**

    ```
    http://localhost/za-pos
    ```

3. **Choose your role** on welcome page

4. **Login** with test credentials above

5. **Start using!**

---

## ❓ **Common Questions**

### **Q: Can I use any barcode scanner?**

A: Yes! Any USB or Bluetooth barcode scanner that works like a keyboard. Most common scanners work (Symbol, Honeywell, Zebra, etc.)

### **Q: What barcode format is supported?**

A: Any alphanumeric format. Current demo uses codes like `BRG001`, `BRG002`, etc. You can change to EAN-13, UPC, Code128, etc.

### **Q: How do I print receipts?**

A: Click the receipt page after transaction → Browser print (Ctrl+P) → Select thermal printer if you have one.

### **Q: Can customers pay online?**

A: Currently the system records the payment method but doesn't process real payments. You can integrate payment gateways (Midtrans, Xendit, etc.) later.

### **Q: How do I add more products?**

A: Login as Admin → Products → Click "Tambah Produk" → Fill form including barcode → Save

### **Q: What if barcode scan doesn't work?**

A: Check:

1. Scanner is connected and powered on
2. Barcode input field is focused (click it)
3. Barcode exists in products table
4. Product has stock > 0

---

## 🎯 **System Flow Summary**

```
CASHIER FLOW:
Login → Dashboard → POS → Scan/Click Products → Add to Cart
→ Apply Discount → Choose Payment → Enter Amount Paid
→ Process → Receipt → Stock Deducted → Transaction Saved

CUSTOMER FLOW:
Register/Login → Browse Products → Add to Cart → Update Quantities
→ Checkout → Select Payment Method → Place Order
→ Order Created (Pending) → View Order History
```

---

## 📞 **Need Help?**

-   Check `DOCUMENTATION.md` for technical details
-   See `TESTING_GUIDE.md` for testing procedures
-   Review `README.md` for installation steps

**All features tested and working! 🎉**
