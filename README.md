# Sistem Inventaris Kantor

Aplikasi web berbasis Laravel untuk membantu pengelolaan inventaris perlengkapan kantor. Aplikasi ini digunakan untuk mengelola data barang, kategori, supplier, transaksi barang masuk dan keluar, serta memantau kondisi stok barang.

## Fitur Utama

1. **Login dan Hak Akses**
   - Autentikasi pengguna.
   - Role Admin dan Petugas.
   - Pembatasan akses berdasarkan peran pengguna.

2. **Pengelolaan Data Master**
   - CRUD kategori barang.
   - CRUD data supplier.
   - CRUD data barang.

3. **Transaksi Inventaris**
   - Pencatatan barang masuk.
   - Pencatatan barang keluar.
   - Riwayat transaksi.
   - Pembatalan transaksi dengan penyesuaian stok.

4. **Laporan Inventaris**
   - Menampilkan laporan stok barang.
   - Informasi stok minimum.
   - Fitur cetak laporan ke PDF.

5. **Dashboard**
   - Statistik jumlah barang, kategori, dan supplier.
   - Informasi stok menipis.
   - Grafik transaksi barang masuk dan keluar.
   - Daftar transaksi terbaru.

## Teknologi yang Digunakan

- PHP 8.3
- Laravel 13
- MySQL
- Bootstrap
- JavaScript
- Chart.js
- Git dan GitHub

## Struktur Database

Aplikasi menggunakan enam tabel utama:

1. `users`
2. `categories`
3. `suppliers`
4. `items`
5. `stock_transactions`
6. `stock_transaction_details`

Relasi antartabel:
- Users memiliki banyak transaksi.
- Suppliers dapat memiliki banyak transaksi.
- Categories memiliki banyak barang.
- Stock Transactions memiliki banyak detail transaksi.
- Items dapat memiliki banyak detail transaksi.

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

```bash
cp .env.example .env
```

### 5. Buat Database

Buat database MySQL dengan nama:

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

### Konfigurasi Akun Demo

Isi kedua variabel berikut pada file `.env` dengan password yang kuat dan berbeda untuk masing-masing akun. Pastikan kedua variabel tidak dibiarkan kosong sebelum menjalankan seeder.

```env
DEMO_ADMIN_PASSWORD=isi_password_admin
DEMO_PETUGAS_PASSWORD=isi_password_petugas
```

Aplikasi menyediakan dua akun demo:
- Admin: `admin@inventaris.test`
- Petugas: `petugas@inventaris.test`

Password ditentukan secara lokal melalui file `.env` dan tidak disimpan dalam repository GitHub.

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Jalankan Migration dan Seeder

```bash
php artisan migrate --seed
```

Perintah ini digunakan pada database baru yang belum berisi tabel aplikasi.

### 8. Install Dependency Frontend

```bash
npm install
```

### 9. Build Asset Frontend

```bash
npm run build
```

### 10. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## Anggota Kelompok

1. Nama: KADEK SUDARSANA
   NIM: 10124187

2. Nama: MOCHAMMAD ZAHY NAUFAL RADEN SYABAN
   NIM: 10124195

Kelas: IF5

## Repository GitHub

https://github.com/Sano-kd/inventaris-barang

---

**Catatan:** Jangan mengunggah file `.env`, password, atau credential database ke repository GitHub.
