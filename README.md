# Backend Company Profile Toko Kue (Laravel)

Paket ini berisi **file aplikasi saja** (tanpa folder `vendor`). Salin ke project Laravel 11/12 baru.

## Cara pasang

```bash
composer create-project laravel/laravel toko-kue
cd toko-kue
composer require barryvdh/laravel-dompdf
```

1. Salin semua isi folder ini (`app`, `bootstrap`, `database`, `resources`, `routes`) ke folder `toko-kue`, timpa file yang sudah ada.
2. Ubah `.env` sesuai isi `.env.example.patch` lalu buat database `toko_kue` di MySQL (phpMyAdmin / Laragon / XAMPP).
3. Jalankan:

```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka `http://localhost:8000` (website) dan `http://localhost:8000/login` (admin).

**Akun admin:** `admin@tokokue.test` / `admin12345`

## Memenuhi ketentuan tugas

| Ketentuan | Lokasi |
|---|---|
| Login/Logout manual (tanpa Breeze/Fortify dsb.) | `AuthController` |
| Session Laravel | `session()->put('admin_id')` di `AuthController::login` |
| Password di-Hash | `Hash::make` di `DatabaseSeeder`, `Hash::check` di login |
| Middleware proteksi admin | `app/Http/Middleware/AdminAuth.php` (alias `admin.auth`) |
| CRUD Produk, Artikel, Galeri, Profil Perusahaan | `app/Http/Controllers/Admin/*` |
| Report PDF (DomPDF) | `ReportController` + `resources/views/admin/reports/products.blade.php` |
| Dashboard ringkasan | `DashboardController` |
| Validasi form | `$request->validate()` di semua controller |
| Upload gambar | Produk, Artikel, Galeri, Logo (disk `public`) |

## Export file .sql

```bash
mysqldump -u root toko_kue > toko_kue.sql
```

## Deploy Wasmer (bonus)

Push project ke GitHub (public), lalu di Wasmer pilih deploy dari repository GitHub dengan template Laravel. Gunakan database yang bisa diakses online (bukan localhost) dan isi variabel `.env` di pengaturan Wasmer. Langkah persisnya dapat berubah, jadi ikuti panduan di dashboard Wasmer.

## Urutan rekaman video demo

Login → Dashboard → Tambah produk (dengan foto) → Ubah produk → Hapus produk → Cetak PDF → Logout.
"# toko-kue" 
"# toko-kue" 
