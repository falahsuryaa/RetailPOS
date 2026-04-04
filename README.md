# 🛒 RetailPOS — Sistem Kasir & Manajemen Toko

![Laravel](https://img.shields.io/badge/Laravel-11-red?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2-blue?style=flat-square&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0-orange?style=flat-square&logo=mysql)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

RetailPOS adalah sistem kasir dan manajemen toko berbasis web yang dibangun dengan **Laravel 11**. Dirancang khusus untuk toko retail dengan tampilan modern, dark mode, dan fitur lengkap mulai dari kasir hingga laporan penjualan.

---

## ✨ Fitur Utama

### 🧾 Kasir / Point of Sale
- Cari produk by nama, SKU, atau barcode
- Tambah/kurang qty langsung di keranjang
- Diskon per transaksi
- 3 metode pembayaran: Tunai, QRIS, Transfer
- Hitung kembalian otomatis
- Nominal cepat (5rb, 10rb, 20rb, 50rb, 100rb)
- Struk transaksi digital

### 📦 Manajemen Produk
- CRUD produk lengkap
- Kategori produk
- SKU & Barcode
- Harga beli & harga jual
- Stok & stok minimum (alert otomatis)
- Multi satuan (pcs, kg, lusin, karton, dll)
- Filter & pencarian produk

### 🏪 Stok & Gudang
- Input stok masuk / keluar / adjustment
- Riwayat mutasi stok lengkap
- Otomatis update stok saat transaksi
- Summary stok harian

### 🛒 Purchase Order
- Buat PO ke supplier
- Multi item per PO
- Auto-generate nomor PO
- Konfirmasi penerimaan → stok otomatis bertambah
- Detail & riwayat PO

### 🚚 Manajemen Supplier
- CRUD supplier
- Data kontak & alamat lengkap
- Status aktif/nonaktif

### 📈 Laporan Penjualan
- Filter periode (dari — sampai tanggal)
- Total transaksi, pendapatan, diskon, item terjual
- Rekap harian dengan rata-rata per transaksi
- Produk terlaris
- Breakdown metode pembayaran
- **Export Excel** (.xlsx)
- **Export PDF** (.pdf)

### 📊 Dashboard Realtime
- Total produk terdaftar
- Transaksi & pendapatan hari ini
- Produk stok menipis
- Grafik pendapatan 7 hari terakhir
- Transaksi terbaru
- Produk terlaris

### 👥 Manajemen User
- CRUD user
- 3 level role: Super Admin, Manager, Kasir
- Reset password user
- Akses menu berdasarkan role

---

## 💳 Metode Pembayaran

| Metode | Keterangan |
|--------|-----------|
| 💵 Tunai | Hitung kembalian otomatis |
| 📱 QRIS | Konfirmasi manual oleh kasir |
| 🏦 Transfer | Konfirmasi manual oleh kasir |

---

## 👤 Role & Akses

| Fitur | Super Admin | Manager | Kasir |
|-------|:-----------:|:-------:|:-----:|
| Dashboard | ✅ | ✅ | ✅ |
| Kasir / Transaksi | ✅ | ✅ | ✅ |
| Riwayat Transaksi | ✅ | ✅ | ✅ |
| Manajemen Produk | ✅ | ✅ | ❌ |
| Manajemen Kategori | ✅ | ✅ | ❌ |
| Stok & Gudang | ✅ | ✅ | ❌ |
| Purchase Order | ✅ | ✅ | ❌ |
| Supplier | ✅ | ✅ | ❌ |
| Laporan | ✅ | ✅ | ❌ |
| Manajemen User | ✅ | ❌ | ❌ |

---

## ⚙️ Requirement

| Software | Versi |
|----------|-------|
| PHP | 8.2+ |
| Laravel | 11 |
| MySQL | 5.7 / 8.0 |
| Composer | 2.x |
| Node.js | 18.x |
| NPM | 9.x |

---

## 🚀 Panduan Instalasi

### 1. Download & Extract Project

Download file ZIP, extract ke folder htdocs (XAMPP) atau www (Laragon).

### 2. Install Dependencies PHP
```bash
composer install
```

### 3. Install Dependencies JavaScript
```bash
npm install
```

### 4. Setup Environment
```bash
# Linux / Mac
cp .env.example .env

# Windows
copy .env.example .env
```

### 5. Generate App Key
```bash
php artisan key:generate
```

### 6. Konfigurasi Database

Buka file `.env`, sesuaikan:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=retailpos
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Buat Database

Buat database baru bernama `retailpos` di phpMyAdmin.

### 8. Jalankan Migration
```bash
php artisan migrate
```

### 9. Publish Package
```bash
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
```

### 10. Jalankan Seeder
```bash
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=CategorySeeder
```

### 11. Setup Storage
```bash
php artisan storage:link
```

### 12. Build Assets
```bash
npm run build
```

### 13. Jalankan Aplikasi
```bash
php artisan serve
```

Buka browser: `http://localhost:8000`

---

## 🔐 Akun Default

| Role | Email | Password |
|------|-------|----------|
| Super Admin | admin@retailpos.com | password123 |

> ⚠️ Segera ganti password setelah login pertama!

---

## 🛠️ Tech Stack

| Layer | Teknologi |
|-------|-----------|
| Backend | Laravel 11, PHP 8.2 |
| Frontend | Blade, Tailwind CSS |
| Database | MySQL |
| Auth | Laravel Breeze + Spatie Permission |
| Export | Laravel Excel, DomPDF |
| Chart | Chart.js |
| Font | Plus Jakarta Sans, Space Grotesk |

---

## 📁 Struktur Database

| Tabel | Keterangan |
|-------|-----------|
| users | Data pengguna |
| roles | Role akses |
| categories | Kategori produk |
| products | Data produk |
| suppliers | Data supplier |
| stock_movements | Riwayat mutasi stok |
| purchase_orders | Purchase order |
| purchase_order_items | Item purchase order |
| transactions | Data transaksi |
| transaction_items | Item transaksi |

---

## ❓ FAQ

**Q: Apakah bisa dipakai di hosting shared?**
A: Bisa, asalkan hosting support PHP 8.2 dan MySQL.

**Q: Apakah tampilan mobile friendly?**
A: Tampilan sudah responsif dan bisa diakses via browser mobile.

**Q: Bagaimana cara tambah kasir baru?**
A: Login sebagai Super Admin → menu Manajemen User → Tambah User → pilih role Kasir.

**Q: Apakah bisa custom logo dan nama toko?**
A: Bisa, edit file `resources/views/layouts/app.blade.php` bagian logo.

---

## 📞 Support

Butuh bantuan instalasi atau custom fitur?

- 📧 Email: falahsuryawan6@gmail.com
- 💬 WhatsApp: +62 89635584373

---

## 📄 Lisensi

MIT License — bebas digunakan dan dimodifikasi.

---

> Dibangun dengan ❤️ menggunakan Laravel 11