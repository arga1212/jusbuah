# Monitoring Buah

Aplikasi web untuk memonitor alur distribusi buah dari gudang pusat ke tenant jus buah, lengkap dengan pelaporan penjualan dan validasi stok.

## Fitur

- **Admin Gudang** — kelola stok gudang, input pengiriman ke tenant, CRUD master data (buah, tenant, menu/resep), lihat request stok
- **Kurir** — lihat tugas pengiriman, upload foto bukti timbangan
- **Staff Tenant** — approve/reject pengiriman, lapor stok siang, input closing penjualan harian, validasi timbang, request stok esok hari
- **Owner** — dashboard ringkasan: stok gudang, pendapatan per tenant, menu terlaris, selisih timbang, riwayat pengiriman

## Persyaratan

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL

## Instalasi

```bash
# 1. Clone & masuk ke direktori
cd monitoring-buah

# 2. Install dependensi PHP
composer install

# 3. Install dependensi frontend
npm install

# 4. Salin file environment
cp .env.example .env

# 5. Generate app key
php artisan key:generate

# 6. Buat database MySQL
mysql -u root -e "CREATE DATABASE IF NOT EXISTS jusbuah"

# 7. Jalankan migrasi & seeder
php artisan migrate --seed

# 8. Buat symlink storage (untuk foto bukti pengiriman)
php artisan storage:link

# 9. Build aset frontend
npm run build

# 10. Jalankan server
php artisan serve
```

Buka `http://localhost:8000` di browser.

## Akun Demo

Semua password: `password`

| Role | Email | Keterangan |
|------|-------|------------|
| Admin Gudang | admin@gudang.com | Kelola stok & pengiriman |
| Owner | owner@jus.com | Dashboard read-only |
| Kurir | kurir@jus.com | Upload bukti pengiriman |
| Tenant 1 | tenant1@jus.com | Staff Tenant Jus 1 |
| Tenant 2 | tenant2@jus.com | Staff Tenant Jus 2 |
| Tenant 3 | tenant3@jus.com | Staff Tenant Jus 3 |
| Tenant 4 | tenant4@jus.com | Staff Tenant Jus 4 |
| Tenant 5 | tenant5@jus.com | Staff Tenant Jus 5 |

## Tech Stack

- Laravel (Blade + Tailwind CSS)
- MySQL
- Alpine.js (interaktivitas ringan)
- Laravel Breeze (auth)
# jusbuah
