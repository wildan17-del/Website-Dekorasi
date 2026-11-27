# Auliia Decoration — Wedding Decoration Dream

Platform digital pemesanan jasa dekorasi pernikahan berbasis **Laravel 13 + MySQL**.
Menghubungkan calon pengantin (customer) dengan vendor dekorasi, lengkap dengan fitur
**Virtual Design Wedding**, pemesanan online, simulasi pembayaran, dan rating/ulasan.

## Kebutuhan

- PHP >= 8.3 (dev: PHP 8.3.30 Laragon)
- Composer 2.x
- MySQL 8.x (Laragon)
- Node.js (opsional, hanya untuk Vite — frontend ini memakai CDN sehingga tidak wajib)

## Langkah Instalasi

```powershell
# 1. Masuk ke folder project
cd C:\AI\weddream

# 2. Buat database (bisa lewat phpMyAdmin atau CLI)
C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS auliia_decoration CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 3. Sesuaikan .env (DB_CONNECTION=mysql, DB_DATABASE=auliia_decoration, DB_USERNAME=root)

# 4. Generate application key (sudah dilakukan saat create-project)
php artisan key:generate

# 5. Jalankan migration + seed data demo
php artisan migrate --seed

# 6. Jalankan server
php artisan serve --port=8000
```

Buka **http://localhost:8000** di browser.

## Akun Demo

| Role     | Email                | Password |
|----------|----------------------|----------|
| Admin    | admin@auliia.id    | password |
| Vendor   | vendor@auliia.id   | password |
| Customer | customer@auliia.id | password |

## Fitur

- **Beranda**: banner, dekorasi populer, vendor terbaik, paket unggulan.
- **Katalog**: filter jenis acara (pernikahan/lamaran/wisuda), pencarian, filter tema & harga, halaman detail dekorasi.
- **Virtual Design Wedding**: pilih tema, warna, bunga, ornamen, model pelaminan;
  preview langsung; simpan desain; kirim ke vendor untuk konsultasi.
- **Paket Silver/Gold/Premium** dengan rincian fasilitas dan harga.
- **Pemesanan**: pilih vendor + paket, isi data acara, lampirkan desain, status pesanan.
- **Pembayaran simulasi**: total, DP 50%, sisa pembayaran, kode referensi.
- **Konsultasi vendor**: formulir konsultasi + kotak masuk vendor (baca/balas).
- **Rating & ulasan** setelah pesanan selesai (menghitung ulang rating vendor).
- **Dashboard Admin**: data user, verifikasi vendor, katalog, paket, pesanan,
  laporan pendapatan harian (7/30/90 hari).
- **Dashboard Vendor**: profil bisnis, CRUD dekorasi & paket, terima/tolak pesanan,
  ubah status pengerjaan, lihat ulasan & konsultasi.
- **Dashboard Customer**: ringkasan, desain tersimpan, riwayat pesanan, pembayaran, ulasan, profil.

## Struktur Penting

```
app/Http/Controllers/          # Auth, publik, Customer/, Vendor/, Admin/
app/Http/Middleware/EnsureRole.php   # middleware role (alias: role)
app/Models/                    # User, Vendor, Decoration, Package, Design,
                               # Booking, Payment, Review, Consultation
database/migrations/           # 9 tabel + role di users
database/seeders/              # VendorSeeder, PackageSeeder, CustomerSeeder
resources/views/               # layouts (app + dashboard), per role
routes/web.php                 # rute publik, auth, customer, vendor, admin
tests/Feature/                 # 34 tes (auth, role, booking, virtual design, CRUD foto)
```

## Pengujian

```powershell
php artisan test --compact     # 34 tes
vendor\bin\pint --dirty --format agent  # format kode
```

## Alur Status Pesanan

`pending` → vendor `accepted` (customer bayar DP) → vendor `completed`
(customer bayar sisa + beri ulasan). Vendor bisa `rejected`, customer bisa
`cancelled` selama masih pending.
