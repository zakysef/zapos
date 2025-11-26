# Panduan Fitur Diskon dan Promosi - ZA-POS

## Overview

Sistem ZA-POS sekarang dilengkapi dengan fitur diskon dan promosi yang lengkap untuk meningkatkan penjualan dan memberikan fleksibilitas dalam strategi pricing.

## Fitur-Fitur Utama

### 1. **Diskon Produk (Product-Level Discount)**

Admin dapat menambahkan diskon langsung pada produk dengan 2 tipe:

#### a. Diskon Persen (%)

-   Contoh: Diskon 15% pada produk A
-   Harga asli: Rp 100.000
-   Harga setelah diskon: Rp 85.000

#### b. Diskon Nominal (Rp)

-   Contoh: Diskon Rp 20.000 pada produk B
-   Harga asli: Rp 150.000
-   Harga setelah diskon: Rp 130.000

**Cara Setting:**

1. Login sebagai Admin
2. Buka menu **Produk** → Pilih produk → **Edit**
3. Pilih **Tipe Diskon** dan masukkan **Nilai Diskon**
4. Klik **Simpan**

Diskon produk akan otomatis ditampilkan di POS dengan label badge hijau dan harga coret.

---

### 2. **Promosi Cart-Level**

Admin dapat membuat promosi yang berlaku untuk keseluruhan transaksi:

#### a. Diskon Persen Global

-   **Tipe**: `percent_discount`
-   **Contoh**: Diskon 10% untuk semua pembelian
-   **Min Purchase**: Opsional (bisa ditambahkan syarat minimal belanja)

#### b. Diskon Nominal Global

-   **Tipe**: `fixed_discount`
-   **Contoh**: Potongan Rp 25.000 untuk semua transaksi
-   **Min Purchase**: Opsional

#### c. Beli X Gratis Y

-   **Tipe**: `buy_x_get_y`
-   **Contoh**: Beli 2 Gratis 1
-   **Applicable Product**: Bisa untuk produk tertentu atau semua produk
-   **Cara Kerja**:
    -   Customer beli 2 produk → dapat 1 gratis
    -   Beli 4 produk → dapat 2 gratis
    -   Diskon dihitung otomatis berdasarkan harga produk gratis

#### d. Minimal Belanja (Min Purchase)

-   **Tipe**: `min_purchase`
-   **Contoh**: Belanja min Rp 500.000 dapat potongan Rp 50.000
-   **Syarat**: Total belanja harus mencapai minimal yang ditentukan

**Cara Membuat Promosi:**

1. Login sebagai Admin
2. Buka menu **Promosi & Diskon**
3. Klik **Tambah Promosi**
4. Isi form:
    - **Nama Promosi**: Nama yang akan ditampilkan
    - **Deskripsi**: Keterangan promosi
    - **Tipe Promosi**: Pilih salah satu tipe di atas
    - **Nilai/Aturan**: Sesuaikan dengan tipe yang dipilih
    - **Tanggal Mulai/Berakhir**: Opsional (kosongkan untuk promosi unlimited)
    - **Prioritas**: Semakin tinggi, semakin didahulukan
    - **Stackable**: Centang jika bisa dikombinasi dengan promo lain
    - **Aktif**: Centang untuk mengaktifkan promosi
5. Klik **Simpan**

---

### 3. **Manual Discount (Cashier)**

Kasir dapat memberikan diskon tambahan saat checkout:

-   Diskon dalam bentuk **persen (0-100%)**
-   Berguna untuk:
    -   Kompensasi customer
    -   Nego khusus
    -   Promo spontan
-   Diskon manual diterapkan **setelah** promosi otomatis
-   **Audit Trail**: Tersimpan siapa kasir yang memberi diskon

**Cara Penggunaan:**

1. Tambahkan produk ke keranjang
2. Masukkan persen diskon di kolom **Diskon (%)**
3. Total akan otomatis dikurangi sesuai persen diskon
4. Klik **Bayar** untuk checkout

---

### 4. **Fitur Search & Click pada POS**

#### Search Produk

-   **2 Input Terpisah**:
    1. **Search Input**: Ketik nama produk untuk mencari
    2. **Barcode Input**: Scan barcode untuk menambahkan ke keranjang
-   Real-time search filtering
-   Case-insensitive

#### Klik Produk

-   Klik langsung pada **card produk** untuk menambahkan ke keranjang
-   Tidak perlu scanner barcode jika tidak tersedia
-   Otomatis increment qty jika produk sudah ada di cart

#### Filter Kategori

-   Klik tombol kategori untuk filter produk berdasarkan kategori
-   Klik "Semua" untuk menampilkan semua produk

---

## Prioritas & Stackability Promosi

### Prioritas

-   Promosi diurutkan berdasarkan **priority** (descending)
-   Priority tinggi diproses lebih dulu
-   Contoh:
    -   Priority 15: Beli 2 Gratis 1
    -   Priority 10: Min Belanja Rp 500K → Diskon Rp 50K
    -   Priority 5: Diskon 10% Global

### Stackable

-   **Stackable = true**: Bisa dikombinasi dengan promo lain
-   **Stackable = false**: Jika sudah diterapkan, promo lain diabaikan
-   Best Practice: Set promo paling menguntungkan sebagai non-stackable dengan priority tinggi

---

## Flow Perhitungan Checkout

```
1. Subtotal = Sum(Product Price × Qty)
   ↓
2. Product Discount diterapkan (jika ada)
   ↓
3. Promosi Cart-Level diterapkan (berdasarkan priority)
   ↓
4. Manual Discount dari Kasir (%)
   ↓
5. Total Discount = Product Discount + Promo Discount + Manual Discount
   ↓
6. After Discount = Subtotal - Total Discount
   ↓
7. Tax = After Discount × Tax Rate (%)
   ↓
8. Total = After Discount + Tax
```

---

## Breakdown yang Disimpan di Database

Setiap transaksi menyimpan detail lengkap:

-   **subtotal**: Total sebelum diskon
-   **discount_amount**: Total semua diskon
-   **tax_amount**: Pajak yang diterapkan
-   **total_amount**: Total akhir
-   **manual_discount_percent**: Persen diskon manual dari kasir
-   **applied_promotions** (JSON): Detail promosi yang diterapkan
    ```json
    [
        {
            "id": 2,
            "name": "Diskon Rp 50.000 untuk Belanja Min Rp 500.000",
            "type": "min_purchase",
            "discount_amount": 50000
        }
    ]
    ```

---

## Testing & Validation

### Test Case 1: Product Discount

1. Buat produk dengan harga Rp 100.000
2. Set diskon 20%
3. Buka POS → Harga tampil Rp 80.000 dengan label `-20%`
4. Tambahkan ke cart → Harga di cart Rp 80.000
5. Checkout → Subtotal menggunakan harga diskon

### Test Case 2: Buy X Get Y

1. Buat promosi: Beli 2 Gratis 1 (priority 15)
2. Tambahkan 3 item produk sama ke cart
3. Checkout → Diskon otomatis = harga 1 produk

### Test Case 3: Min Purchase

1. Buat promosi: Min Rp 500K dapat potongan Rp 50K
2. Belanja total Rp 450K → Promo tidak berlaku
3. Belanja total Rp 550K → Dapat potongan Rp 50K

### Test Case 4: Kombinasi Semua

1. Produk A (Rp 100K dengan diskon 10% = Rp 90K) × 6 = Rp 540K
2. Promo Beli 2 Gratis 1 → Free 3 items = Rp 270K discount
3. Subtotal after promo = Rp 270K
4. Manual discount 5% = Rp 13.500
5. After all discount = Rp 256.500
6. Tax 10% = Rp 25.650
7. **Total = Rp 282.150**

---

## Tips & Best Practices

### Untuk Admin:

1. **Set Priority dengan Bijak**: Promo paling menguntungkan customer = priority tertinggi
2. **Gunakan Tanggal**: Set start/end date untuk promo terbatas
3. **Monitor Performa**: Cek laporan penjualan untuk evaluasi efektivitas promo
4. **Nonaktifkan Promo Lama**: Jangan hapus, cukup nonaktifkan untuk history

### Untuk Kasir:

1. **Cek Harga**: Pastikan harga sudah include product discount
2. **Manual Discount**: Gunakan dengan bijak, ada audit trail
3. **Komunikasi**: Jelaskan promo yang berlaku ke customer
4. **Search Feature**: Gunakan search jika scanner tidak tersedia

---

## Troubleshooting

### Promosi Tidak Terapply

-   **Cek Status**: Pastikan `is_active = true`
-   **Cek Tanggal**: Pastikan dalam rentang start/end date
-   **Cek Syarat**: Min purchase sudah terpenuhi?
-   **Cek Priority**: Apakah ada promo lebih tinggi yang non-stackable?

### Product Discount Tidak Muncul

-   **Cek Tipe**: Pastikan bukan `none`
-   **Cek Nilai**: Pastikan `discount_value > 0`
-   **Refresh**: Reload halaman POS

### Search Tidak Berfungsi

-   Pastikan JavaScript aktif
-   Cek console browser untuk error
-   Pastikan produk punya nama (bukan null)

---

## Update Selanjutnya (Roadmap)

1. ✅ Product-level discount
2. ✅ Cart-level promotions
3. ✅ Buy X Get Y
4. ✅ Min purchase discount
5. ✅ Manual discount dari kasir
6. ✅ Search & click to add di POS
7. 🔲 Coupon/Voucher code
8. 🔲 Point/Loyalty program
9. 🔲 Flash sale dengan countdown
10. 🔲 Category-specific promotions

---

## Support & Feedback

Untuk pertanyaan atau feedback terkait fitur diskon dan promosi, hubungi tim development.

**Version**: 1.0.0  
**Last Updated**: 24 Oktober 2025
