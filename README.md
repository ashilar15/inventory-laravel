# Aplikasi Inventaris Barang

Aplikasi web untuk mengelola inventaris barang, dibangun dengan Laravel 13 dan PostgreSQL. Dilengkapi hak akses Admin/User, dashboard grafik, ekspor PDF, dan pencatatan aktivitas pengguna.

## Fitur

- Autentikasi (Laravel Breeze) dengan role **Admin** dan **User**
- Kelola data barang (tambah, lihat, ubah, hapus)
- Upload gambar barang (JPG/JPEG/PNG, maksimal 2 MB)
- Pencarian, filter status stok, pengurutan, dan pagination
- Status stok otomatis: **Aman** (lebih dari 10), **Menipis** (1–10), **Habis** (0)
- Dashboard statistik dengan 4 grafik
- Ekspor PDF mengikuti filter yang sedang aktif
- Activity Log: tambah, ubah, hapus, login, dan logout, dengan filter pengguna, jenis aktivitas, dan tanggal
- Tampilan responsif

## Hak Akses

| Role  | Akses                                                         |
| ----- | ------------------------------------------------------------- |
| Admin | Dashboard, tambah/ubah/hapus barang, ekspor PDF, Activity Log |
| User  | Daftar barang (cari, filter, urutkan) dan detail barang       |

## Teknologi

- Laravel 13 (PHP 8.5)
- PostgreSQL
- Bootstrap 5 dan Bootstrap Icons
- Chart.js
- SweetAlert2

## Screenshot

### Login

![Halaman login](screenshots/01-login.png)

### Dashboard

![Dashboard admin](screenshots/02-dashboard.png)

### Daftar Barang

![Daftar barang](screenshots/03-barang-list.png)

### Detail Barang

![Detail barang](screenshots/04-barang-detail.png)

### Tambah Barang

![Form tambah barang](screenshots/05-barang-tambah.png)

### Activity Log

![Activity Log](screenshots/06-activity-log.png)

## Cara Menjalankan

**Kebutuhan:** PHP 8.5 (dengan ekstensi `pdo_pgsql`), Composer, Node.js, dan PostgreSQL.

1. Clone repository

    ```bash
    git clone https://github.com/ashilar15/inventory-laravel.git
    cd inventory-laravel
    ```

2. Pasang dependensi

    ```bash
    composer install
    npm install
    npm run build
    ```

3. Siapkan file environment (di Windows CMD pakai `copy`, di Linux/macOS pakai `cp`)

    ```bash
    copy .env.example .env
    php artisan key:generate
    ```

4. Buat database PostgreSQL kosong, lalu sesuaikan bagian ini di `.env`

    ```env
    DB_CONNECTION=pgsql
    DB_HOST=127.0.0.1
    DB_PORT=5432
    DB_DATABASE=nama_database
    DB_USERNAME=postgres
    DB_PASSWORD=password_database
    ```

5. Jalankan migrasi, seeder, dan tautan storage

    ```bash
    php artisan migrate --seed
    php artisan storage:link
    ```

6. Jalankan aplikasi

    ```bash
    php artisan serve
    ```

    Buka `http://127.0.0.1:8000/login`.

## Akun Demo

Dibuat otomatis oleh seeder, hanya untuk percobaan di komputer lokal.

| Role  | Email             | Password   |
| ----- | ----------------- | ---------- |
| Admin | `admin@demo.test` | `password` |
| User  | `user@demo.test`  | `password` |

Data barang awalnya kosong. Tambahkan lewat akun Admin.

## Author

**Ashilar Rizqi** — GitHub: [@ashilar15](https://github.com/ashilar15)
