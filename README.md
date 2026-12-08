# Sari Dharma — Katalog Dupa & Sarana Sembahyang Hindu (Order WhatsApp)

Aplikasi web katalog UMKM berbasis **Laravel 13 + Blade + Tailwind CSS + Alpine.js + SQLite** yang dirancang khusus untuk toko perlengkapan sembahyang di Bali (*Sari Dharma*).

Pembeli dapat melihat katalog secara responsif (HP & Desktop), memeriksa rincian satuan produk (per bal, pack, toples, pcs, set, lembar), memasukkan barang ke keranjang, lalu mengirim format pesanan otomatis ke WhatsApp admin toko—sementara seluruh log pesanan dan stok tetap tercatat di database.

---

## Tampilan Aplikasi

### 1. Landing Page Interaktif (`/`)
Dilengkapi *auto-slide* Sorotan Produk, preview kategori, pencocok aroma dupa, simulasi hitung paket rahinan, dan tombol cepat Tanya WA.
![Landing Page Sari Dharma](docs/screenshots/landing.png)

### 2. Katalog Produk & Order WhatsApp (`/katalog`)
Pencarian instan, filter kategori, modal detail lengkap dengan rincian satuan jual, *slide-over cart drawer*, dan generator format pesan `wa.me`.
![Katalog Sari Dharma](docs/screenshots/katalog.png)

### 3. Panel Admin UMKM (`/admin`)
Dilindungi autentikasi Laravel: kelola produk + upload foto, **1-klik toggle status stok** (`Ready / PO / Habis`), peringatan **Reorder Point (ROP)** otomatis saat `stock_qty <= rop_limit`, CRUD kategori, pengaturan toko, dan riwayat order WA.
![Panel Admin Sari Dharma](docs/screenshots/admin.png)

---

## Fitur Utama

* **Landing Page Interaktif (`/`):** *Auto-slide* produk unggulan, pencocok aroma dupa, dan kalkulator estimasi paket rahinan.
* **Katalog Pembeli (`/katalog`):** Pencarian cepat, filter *Ready saja*, rincian satuan jual (`sell_unit`, `package_detail`, `usage_note`), keranjang persisten (`localStorage`), dan pencatatan order ke tabel `order_logs` (`POST /api/orders`) dengan perhitungan total harga di server.
* **Autentikasi (`/login`, `/register`, `/forgot-password`):** Berbasis session Laravel Auth + proteksi middleware `auth` untuk seluruh route `/admin/*`.
* **Panel Admin UMKM (`/admin`):**
  * Statistik produk & jumlah produk yang perlu restok (**ROP Alert**).
  * **1-Klik Toggle Stok** (`PATCH /admin/products/{id}/stock`).
  * CRUD Produk + upload gambar (`storage/app/public/products`).
  * CRUD Kategori (`POST/PUT/DELETE /admin/categories`).
  * **Inventory & Mutasi Stok:** Konfirmasi / batalkan order WA (potong stok otomatis saat dikonfirmasi), catat barang masuk/keluar/opname, dan riwayat mutasi stok (`stock_movements`).
  * **Laporan Daily / Weekly / Monthly:** Grafik tren & top produk (*Chart.js*), analisis rata-rata keluar/hari & saran ROP, **Export CSV**, serta **Cetak Fisik / Save PDF** (`@media print`).
  * Pengaturan Toko (nama, tagline, nomor WA tujuan order, alamat, jam buka, status buka/tutup).
  * Riwayat Order WhatsApp (50 transaksi terakhir).

---

## Tech Stack

* **Backend:** PHP 8.4+, Laravel 13
* **Database:** SQLite (dapat dipindah ke MySQL via `.env`)
* **Frontend:** Blade Template, Tailwind CSS, Alpine.js

---

## Cara Menjalankan di Lokal

```bash
# 1. Masuk ke folder project
cd sari-dharma-katalog

# 2. Install dependensi PHP
composer install

# 3. Salin file environment & buat app key
cp .env.example .env
php artisan key:generate

# 4. Siapkan database SQLite & jalankan migrasi + seeder
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link

# 5. Jalankan server lokal
php artisan serve
```

Buka di browser:
* **Landing Page:** `http://127.0.0.1:8000`
* **Katalog:** `http://127.0.0.1:8000/katalog`
* **Admin Login:** `http://127.0.0.1:8000/login`
  * Email demo: `admin@saridharma.test`
  * Password demo: `admin123`

---

## Pengembang
Dikembangkan oleh **I Komang Gede Satria Arimbawa** (`@satria_arimbwa`).
