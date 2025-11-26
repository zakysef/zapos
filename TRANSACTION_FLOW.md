# 📋 TRANSACTION FLOW & STATUS DOCUMENTATION

## 🔄 Jenis Transaksi dalam Sistem

Sistem ZA-POS memiliki **2 jenis transaksi** yang berbeda:

### 1. **Transaksi Cashier (POS)**

-   **Dibuat oleh**: Kasir menggunakan POS terminal
-   **Status**: `completed` (langsung selesai)
-   **User ID**: ID kasir yang melakukan transaksi
-   **Payment Method**: cash, debit, credit, ewallet
-   **Flow**: Langsung → Completed

### 2. **Transaksi Customer (Online Order)**

-   **Dibuat oleh**: Customer melalui website
-   **Status**: `pending` → `completed`/`cancelled`
-   **User ID**: ID customer yang order
-   **Payment Method**: cash, transfer, ewallet, debit, credit
-   **Flow**: Pending → Konfirmasi → Completed

---

## 💰 ALUR PEMBAYARAN CUSTOMER

### **1. CASH (Tunai)**

#### Proses:

1. Customer browse produk di website
2. Tambah produk ke keranjang
3. Checkout → Pilih metode: **CASH**
4. Order dibuat dengan status: `pending`
5. Customer datang ke toko
6. Kasir/Admin cek order di sistem
7. Customer bayar tunai
8. Kasir/Admin update status → `completed`
9. Stok produk sudah dikurangi saat order dibuat

#### Status Flow:

```
[Order Created] → pending
    ↓
[Customer datang ke toko]
    ↓
[Bayar tunai ke kasir]
    ↓
[Kasir update status] → completed
```

#### Mengapa Pending?

-   Customer belum datang ke toko
-   Pembayaran belum diterima
-   Mencegah abuse (order tanpa pickup)
-   Kasir perlu verifikasi fisik

---

### **2. TRANSFER BANK**

#### Proses:

1. Customer browse produk di website
2. Tambah produk ke keranjang
3. Checkout → Pilih metode: **TRANSFER**
4. Order dibuat dengan status: `pending`
5. Customer mendapat nomor rekening & total transfer
6. Customer transfer ke rekening toko
7. Customer upload bukti transfer (atau kirim ke admin)
8. Admin cek rekening bank
9. Jika transfer valid → Admin update status ke `completed`
10. Jika tidak valid/tidak transfer → Admin update ke `cancelled`

#### Status Flow:

```
[Order Created] → pending
    ↓
[Customer transfer]
    ↓
[Upload/kirim bukti]
    ↓
[Admin verifikasi]
    ├── Valid → completed
    └── Tidak valid → cancelled
```

#### Mengapa Pending?

-   Transfer butuh waktu (tidak instant)
-   Perlu verifikasi manual oleh admin
-   Bukti transfer perlu dicek
-   Nominal transfer harus sesuai

---

### **3. E-WALLET (QRIS/GoPay/OVO/Dana)**

#### Proses (Manual - Saat Ini):

1. Customer browse produk di website
2. Tambah produk ke keranjang
3. Checkout → Pilih metode: **E-WALLET**
4. Order dibuat dengan status: `pending`
5. Customer mendapat QR Code atau nomor e-wallet
6. Customer scan QRIS / transfer ke e-wallet
7. Customer screenshot bukti pembayaran
8. Kirim bukti ke admin via WhatsApp/email
9. Admin verifikasi
10. Admin update status ke `completed`

#### Proses (Otomatis - Jika Payment Gateway Ter-integrasi):

1. Customer browse produk di website
2. Tambah produk ke keranjang
3. Checkout → Pilih metode: **E-WALLET**
4. Redirect ke Payment Gateway (Midtrans/Xendit)
5. Customer bayar via QRIS/GoPay/OVO/Dana
6. Payment Gateway kirim callback ke sistem
7. Sistem otomatis update status ke `completed`
8. Customer terima notifikasi

#### Status Flow (Manual):

```
[Order Created] → pending
    ↓
[Customer bayar via e-wallet]
    ↓
[Kirim bukti pembayaran]
    ↓
[Admin verifikasi] → completed
```

#### Status Flow (Otomatis - Future):

```
[Order Created] → pending
    ↓
[Redirect ke Payment Gateway]
    ↓
[Customer bayar]
    ↓
[Webhook callback]
    ↓
[Auto update] → completed
```

#### Mengapa Pending?

-   **Manual**: Butuh verifikasi bukti pembayaran
-   **Otomatis**: Menunggu callback dari payment gateway
-   Network delay possible
-   Transaksi bisa gagal di payment gateway

---

### **4. DEBIT/CREDIT CARD**

#### Proses (Saat Ini - Manual):

1. Customer browse produk di website
2. Tambah produk ke keranjang
3. Checkout → Pilih metode: **DEBIT/CREDIT**
4. Order dibuat dengan status: `pending`
5. Customer datang ke toko dengan kartu
6. Kasir gesek kartu via EDC machine
7. Transaksi berhasil → Kasir update status ke `completed`

#### Proses (Online - Jika Payment Gateway Ter-integrasi):

1. Customer browse produk di website
2. Tambah produk ke keranjang
3. Checkout → Pilih metode: **DEBIT/CREDIT**
4. Redirect ke Payment Gateway
5. Customer input data kartu
6. 3D Secure verification (OTP)
7. Pembayaran berhasil
8. Callback otomatis → Status: `completed`

#### Status Flow:

```
[Order Created] → pending
    ↓
[Payment process]
    ├── Success → completed
    └── Failed → cancelled
```

---

## 🔐 MENGAPA STATUS 'PENDING' ITU PENTING?

### **Alasan Bisnis:**

1. **Fraud Prevention**: Mencegah order palsu
2. **Stock Management**: Stok reserved tapi belum final
3. **Payment Verification**: Memastikan pembayaran valid
4. **Refund Handling**: Mudah cancel jika customer batal

### **Alasan Teknis:**

1. **Payment Gateway Delay**: Callback butuh waktu
2. **Network Issues**: Transaksi bisa timeout
3. **Manual Verification**: Admin perlu cek pembayaran
4. **Business Process**: Kasir perlu konfirmasi pickup

---

## 📊 STATUS TRANSAKSI

### **1. `pending`**

-   **Arti**: Menunggu konfirmasi/pembayaran
-   **Customer Order**: ✅ Yes (default untuk customer)
-   **Cashier POS**: ❌ No (langsung completed)
-   **Action**: Admin/Kasir perlu verifikasi

### **2. `completed`**

-   **Arti**: Transaksi selesai, pembayaran diterima
-   **Customer Order**: ✅ Setelah diverifikasi
-   **Cashier POS**: ✅ Default (langsung)
-   **Action**: Tidak perlu action, transaksi final

### **3. `cancelled`**

-   **Arti**: Transaksi dibatalkan
-   **Alasan**:
    -   Customer tidak jadi beli
    -   Pembayaran tidak valid
    -   Stok habis
    -   Request cancel dari customer
-   **Action**: Stok dikembalikan (jika sudah dikurangi)

---

## 🔄 CARA UPDATE STATUS TRANSAKSI

### **Untuk Admin/Kasir:**

1. **Masuk ke menu Transaksi/Orders**
2. **Filter status: Pending**
3. **Klik detail order**
4. **Cek informasi:**

    - Produk yang dipesan
    - Total pembayaran
    - Metode pembayaran
    - Bukti pembayaran (jika ada)

5. **Verifikasi pembayaran:**

    - **Cash**: Customer sudah datang & bayar? → Completed
    - **Transfer**: Cek rekening bank, transfer masuk? → Completed
    - **E-Wallet**: Cek notifikasi/bukti, pembayaran masuk? → Completed
    - **Debit/Credit**: EDC berhasil? → Completed

6. **Update status:**
    - Klik tombol "Mark as Completed" → Status: completed
    - Atau klik "Cancel Order" → Status: cancelled

---

## 🎯 REKOMENDASI IMPROVEMENT

### **Short Term (Manual):**

1. ✅ Tambah halaman "Pending Orders" di Dashboard Cashier
2. ✅ Notifikasi email/SMS ke admin saat ada order baru
3. ✅ Upload bukti pembayaran dari customer
4. ✅ Quick action button untuk update status

### **Long Term (Automation):**

1. 🔄 Integrasi Payment Gateway (Midtrans/Xendit)
2. 🔄 Auto-update status via webhook
3. 🔄 Real-time notification untuk admin
4. 🔄 Customer tracking page (cek status order)
5. 🔄 Auto-cancel jika tidak dibayar dalam X jam

---

## 📱 CUSTOMER EXPERIENCE

### **Apa yang Customer Lihat:**

#### **Status: Pending**

```
🕐 Order Anda sedang diproses
   Nomor Order: TRX-20251024-0001
   Status: Menunggu Pembayaran

   Metode: Transfer Bank
   Total: Rp 150,000

   Silakan transfer ke:
   BCA: 1234567890 a.n. Toko ZA

   Upload bukti transfer: [Upload Button]
```

#### **Status: Completed**

```
✅ Order Selesai
   Nomor Order: TRX-20251024-0001
   Status: Pembayaran Dikonfirmasi

   Terima kasih atas pembelian Anda!

   [Download Invoice] [View Details]
```

#### **Status: Cancelled**

```
❌ Order Dibatalkan
   Nomor Order: TRX-20251024-0001
   Status: Dibatalkan

   Alasan: Pembayaran tidak valid

   Jika ada pertanyaan, hubungi kami.
```

---

## 🔧 TECHNICAL NOTES

### **Database Field:**

```php
$table->enum('status', ['pending', 'completed', 'cancelled'])
      ->default('completed'); // Default untuk POS cashier
```

### **Logic Saat Create Order:**

**Cashier POS:**

```php
'status' => 'completed' // Langsung selesai
```

**Customer Checkout:**

```php
'status' => 'pending' // Butuh konfirmasi
```

### **Update Status:**

```php
// Approve payment
$transaction->update(['status' => 'completed']);

// Cancel order & restore stock
$transaction->update(['status' => 'cancelled']);
foreach ($transaction->details as $detail) {
    $detail->product->increment('stock', $detail->quantity);
}
```

---

## ✅ CHECKLIST IMPLEMENTASI

-   [x] Migration dengan status enum
-   [x] Default status 'completed' untuk POS
-   [x] Default status 'pending' untuk customer
-   [ ] Halaman Pending Orders untuk kasir
-   [ ] Button update status (approve/cancel)
-   [ ] Email notification untuk order baru
-   [ ] Customer upload bukti transfer
-   [ ] Payment gateway integration (future)
-   [ ] Auto-cancel pending orders (future)
-   [ ] Customer order tracking page (future)

---

**Last Updated**: 24 Oktober 2025
**Version**: 1.0
**Author**: ZA-POS System Documentation
