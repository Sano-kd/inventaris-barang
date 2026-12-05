# Sistem Inventaris Kantor

Sistem Inventaris Kantor merupakan aplikasi web berbasis Laravel yang dikembangkan untuk membantu pengelolaan inventaris perlengkapan kantor. Aplikasi ini menyediakan pengelolaan data barang, kategori, supplier, transaksi barang masuk dan keluar, serta pemantauan persediaan barang.

## Fitur Utama

1. **Login dan Hak Akses**
   - Autentikasi pengguna.
   - Dua role pengguna, yaitu Admin dan Petugas.
   - Pembatasan akses berdasarkan peran pengguna.

2. **Pengelolaan Data Master**
   - CRUD kategori barang.
   - CRUD data supplier.
   - CRUD data barang.

3. **Transaksi Inventaris**
   - Pencatatan barang masuk dan barang keluar.
   - Pengelolaan detail transaksi.
   - Riwayat transaksi dengan fitur pencarian dan filter.
   - Pembatalan transaksi dengan penyesuaian stok otomatis.

4. **Dashboard**
   - Statistik jumlah barang, kategori, dan supplier.
   - Grafik transaksi barang masuk dan keluar.
   - Informasi stok menipis.
   - Daftar transaksi terbaru.

5. **Laporan Inventaris**
   - Menampilkan laporan persediaan barang.
   - Informasi stok minimum.
   - Filter laporan.
   - Fitur cetak laporan ke PDF.

## Teknologi yang Digunakan

- PHP 8.3
- Laravel 13
- MySQL
- Blade Template
- Bootstrap
- JavaScript
- Chart.js
- Composer dan NPM
- Git dan GitHub

## Struktur Database

Aplikasi menggunakan enam tabel utama:

| Tabel | Primary Key | Foreign Key |
|---|---|---|
| `users` | `id` | - |
| `categories` | `id` | - |
| `suppliers` | `id` | - |
| `items` | `id` | `category_id` |
| `stock_transactions` | `id` | `user_id`, `supplier_id` |
| `stock_transaction_details` | `id` | `stock_transaction_id`, `item_id` |

**Relasi antartabel:**

- Users dengan Stock Transactions: One to Many.
- Suppliers dengan Stock Transactions: One to Many.
- Categories dengan Items: One to Many.
- Stock Transactions dengan Stock Transaction Details: One to Many.
- Items dengan Stock Transaction Details: One to Many.

Keterangan: Kolom `supplier_id` pada tabel `stock_transactions` bersifat nullable karena supplier digunakan pada transaksi barang masuk, sedangkan transaksi barang keluar mencatat penerima.

## Cara Menjalankan Aplikasi

### 1. Clone Repository

```bash
git clone https://github.com/Sano-kd/inventaris-barang.git
```

### 2. Masuk ke Folder Proyek

```bash
cd inventaris-barang
```

### 3. Install Dependency Laravel

```bash
composer install
```

### 4. Siapkan File Environment

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

### 5. Buat Database

Jalankan MySQL melalui Laragon atau layanan MySQL lokal, kemudian buat database dengan nama:

```text
inventaris_barang
```

Sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventaris_barang
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL lokal.

### 6. Konfigurasi Akun Demo

Isi kedua variabel berikut pada bagian akhir file `.env` menggunakan password yang kuat dan berbeda untuk masing-masing akun. Pastikan kedua variabel tidak dibiarkan kosong sebelum menjalankan seeder.

```env
DEMO_ADMIN_PASSWORD=isi_password_admin
DEMO_PETUGAS_PASSWORD=isi_password_petugas
```

Aplikasi menyediakan dua akun demo:

- Admin: `admin@inventaris.test`
- Petugas: `petugas@inventaris.test`

Password ditentukan secara lokal melalui file `.env` dan disimpan dalam bentuk hash pada database, bukan di repository GitHub.

### 7. Generate Application Key

```bash
php artisan key:generate
```

### 8. Jalankan Migration dan Seeder

```bash
php artisan migrate --seed
```

Perintah ini menjalankan migration dan seeder untuk menyiapkan tabel aplikasi, lima kategori awal, akun Admin, dan akun Petugas.

Perintah tersebut digunakan saat instalasi awal pada database yang belum memiliki struktur tabel aplikasi.

### 9. Install Dependency Frontend

```bash
npm install
```

### 10. Build Asset Frontend

```bash
npm run build
```

### 11. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## Anggota Kelompok

1. **Kadek Sudarsana**
   - NIM: 10124187

2. **Mochammad Zahy Naufal Raden Sya’ban**
   - NIM: 10124195

Kelas: IF5

## Repository GitHub

https://github.com/Sano-kd/inventaris-barang

---

**Catatan Keamanan:** Jangan mengunggah file `.env`, password akun demo, atau credential database ke repository GitHub. Gunakan `.env.example` sebagai contoh konfigurasi tanpa menyertakan password sebenarnya.