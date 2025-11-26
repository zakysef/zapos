# 🚀 Quick Start Guide - ZA-POS

## 🎯 Cara Menggunakan Sistem

### 1️⃣ Login ke Sistem

**Buka Browser**: `http://localhost:8000`

Anda akan melihat **Landing Page** dengan 3 pilihan login:

#### 👨‍💼 Login sebagai Administrator

```
Email: admin@zapos.com
Password: admin123
```

**Akses**: Dashboard Admin dengan fitur lengkap

#### 💳 Login sebagai Kasir

```
Email: kasir1@zapos.com
Password: kasir123
```

**Akses**: POS (Point of Sale) Interface

---

## 📊 ADMIN - Panduan Lengkap

### A. Dashboard Overview

Setelah login sebagai admin, Anda akan melihat:

-   **4 Card Statistik**: Penjualan Hari Ini, Produk Terjual, Total Produk, Total Kasir
-   **Grafik Penjualan Bulanan**: Line chart dengan data penjualan
-   **Produk Terlaris**: Top 5 produk dengan total penjualan
-   **Transaksi Terbaru**: 10 transaksi terakhir dengan detail

### B. Manajemen Produk

#### Lihat Semua Produk

1. Klik menu **"Produk"** di sidebar
2. Anda akan melihat grid produk dengan gambar, harga, dan stok
3. Gunakan **Search Bar** untuk cari produk
4. Filter by **Kategori** atau **Status Stok**

#### Tambah Produk Baru

1. Klik tombol **"+ Tambah Produk"**
2. Isi form:
    - Pilih Kategori
    - Nama Produk
    - Barcode (auto-generated, bisa diubah)
    - Harga
    - Stok
    - Minimum Stok (untuk alert)
    - Deskripsi
    - Upload Gambar (optional)
3. Klik **"Simpan"**

#### Edit Produk

1. Klik icon **Pensil (Edit)** pada card produk
2. Update data yang diperlukan
3. Klik **"Update"**

#### Hapus Produk

1. Klik icon **Trash (Hapus)** pada card produk
2. Konfirmasi penghapusan
3. Produk akan dihapus dari sistem

### C. Manajemen Kategori

#### Tambah Kategori

1. Klik menu **"Kategori"** di sidebar
2. Klik **"+ Tambah Kategori"**
3. Isi Nama dan Deskripsi
4. Klik **"Simpan"**

#### Edit/Hapus Kategori

-   **Edit**: Klik tombol "Edit" pada tabel
-   **Hapus**: Hanya bisa hapus kategori yang tidak memiliki produk

### D. Manajemen User/Kasir

#### Tambah Kasir Baru

1. Klik menu **"User Management"**
2. Klik **"+ Tambah User"**
3. Isi form:
    - Nama
    - Email
    - Password
    - Role (Kasir/Admin)
4. Klik **"Simpan"**

#### Reset Password Kasir

1. Klik tombol **"Reset Password"** pada user
2. Masukkan password baru
3. Klik **"Update"**

#### Aktivasi/Deaktivasi

-   Toggle switch untuk activate/deactivate user

### E. Laporan Penjualan

#### Lihat Laporan

1. Klik menu **"Laporan Penjualan"**
2. Pilih filter:
    - Tanggal mulai
    - Tanggal akhir
    - Kategori (optional)
3. Klik **"Tampilkan"**

#### Export Laporan

-   **PDF**: Klik tombol "Export PDF"
-   **Excel**: Klik tombol "Export Excel"

### F. Pengaturan Sistem

#### Update Info Toko

1. Klik menu **"Pengaturan Sistem"**
2. Update:
    - Nama Toko
    - Alamat
    - Telepon
    - Upload Logo (optional)
3. Klik **"Simpan"**

#### Setting Pajak

1. Scroll ke section "Pajak"
2. Input persentase pajak (contoh: 10 untuk 10%)
3. Klik **"Simpan"**

---

## 💳 KASIR - Panduan POS

### A. Memulai Transaksi

#### Cara 1: Scan Barcode

1. Fokus pada **Input Barcode** (auto-focus)
2. Scan barcode produk
3. Tekan **Enter**
4. Produk otomatis masuk ke keranjang

#### Cara 2: Klik Produk

1. Lihat grid produk di sebelah kiri
2. Klik card produk yang diinginkan
3. Produk masuk ke keranjang

#### Cara 3: Search Manual

1. Ketik nama produk di search bar
2. Pilih produk dari hasil pencarian
3. Klik untuk add to cart

### B. Manage Keranjang

#### Ubah Quantity

-   **Tambah**: Klik tombol **+**
-   **Kurang**: Klik tombol **-**
-   **Hapus**: Klik icon **X** di pojok kanan item

#### Clear Cart

-   Klik tombol **"Batal"** di bawah
-   Konfirmasi untuk clear semua item

### C. Proses Pembayaran

#### 1. Klik Tombol "Bayar"

Setelah semua produk dimasukkan, klik **"Bayar"**

#### 2. Pilih Metode Pembayaran

-   **💵 Cash**: Untuk pembayaran tunai
-   **💳 Debit Card**: Untuk pembayaran debit
-   **💳 Credit Card**: Untuk pembayaran kredit
-   **👛 E-Wallet**: Untuk e-wallet (OVO, GoPay, dll)

#### 3. Input Pembayaran (Jika Cash)

-   Ketik jumlah uang yang dibayar
-   Atau klik quick button: **50K, 100K, 200K**
-   Kembalian akan otomatis dihitung

#### 4. Proses Transaksi

-   Klik **"Proses Pembayaran"**
-   Sistem akan:
    -   Generate kode transaksi
    -   Kurangi stok produk
    -   Simpan transaksi
    -   Tampilkan struk

### D. Struk Transaksi

#### Cetak/Download Struk

1. Setelah transaksi berhasil
2. Otomatis redirect ke halaman struk
3. Pilih:
    - **Print**: Langsung cetak
    - **Download PDF**: Download struk dalam format PDF
    - **Transaksi Baru**: Kembali ke POS

### E. Riwayat Transaksi

#### Lihat History

1. Klik tombol **"Riwayat"** di top bar
2. Anda akan melihat semua transaksi hari ini
3. Klik transaksi untuk detail

#### Filter Transaksi

-   Filter by tanggal
-   Filter by metode pembayaran
-   Search by kode transaksi

---

## 🎨 Tips & Tricks

### Untuk Admin:

✅ **Monitor Stok Rendah**

-   Cek dashboard untuk badge "Stok Menipis"
-   Set minimum stok sesuai kebutuhan
-   Restock sebelum habis

✅ **Analisa Penjualan**

-   Lihat grafik di dashboard
-   Perhatikan produk terlaris
-   Adjust stok berdasarkan trend

✅ **Kelola User**

-   Berikan akses sesuai role
-   Deactivate user yang sudah tidak aktif
-   Regular update password

### Untuk Kasir:

✅ **Kerja Cepat**

-   Gunakan barcode scanner
-   Hafalkan shortcut keyboard
-   Manfaatkan category filter

✅ **Akurasi Transaksi**

-   Cek ulang item sebelum bayar
-   Pastikan jumlah pembayaran benar
-   Hitung kembalian dengan teliti

✅ **Customer Service**

-   Cetak struk untuk customer
-   Berikan informasi promo
-   Ramah dan cepat

---

## ⚠️ Troubleshooting

### Login Gagal

**Problem**: Email/password salah
**Solution**: Cek kembali credentials di documentation

### Produk Tidak Muncul

**Problem**: Filter kategori aktif
**Solution**: Klik "Semua" pada tab kategori

### Barcode Tidak Terbaca

**Problem**: Scanner tidak terdeteksi
**Solution**:

1. Cek koneksi scanner
2. Gunakan manual input
3. Ketik barcode + Enter

### Stok Tidak Berkurang

**Problem**: Transaksi berhasil tapi stok tetap
**Solution**: Refresh halaman atau contact admin

### Payment Modal Tidak Muncul

**Problem**: Cart masih kosong
**Solution**: Tambahkan minimal 1 produk

---

## 📞 Need Help?

### Contact Support:

-   **Email**: support@zapos.com
-   **Phone**: +62 812-3456-7890
-   **WhatsApp**: Available 24/7

### Documentation:

-   Full documentation: `DOCUMENTATION.md`
-   API docs: Coming soon
-   Video tutorial: Check YouTube channel

---

## 🎯 Best Practices

### Security:

✅ Logout setelah selesai shift
✅ Jangan share password
✅ Lock screen jika meninggalkan komputer

### Operations:

✅ Backup data regular
✅ Update produk berkala
✅ Check stok setiap hari
✅ Review laporan mingguan

### Customer Experience:

✅ Proses cepat dan akurat
✅ Selalu cek kembalian
✅ Berikan struk
✅ Senyum dan ramah 😊

---

**Happy Selling with ZA-POS! 🎉**
