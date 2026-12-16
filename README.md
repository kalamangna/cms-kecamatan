# CMS Kecamatan Kabupaten Sinjai

Sistem informasi portal resmi multi-tenant untuk seluruh kecamatan di Kabupaten Sinjai berbasis Laravel 12 dan Filament v4.

## Fitur Utama

- Arsitektur multi-tenant untuk banyak subdomain kecamatan dalam satu basis kode dan basis data
- Publikasi profil kecamatan, aparatur terintegrasi SIMPEG, berita, pengumuman, galeri, dan arsip dokumen
- Statistik indikator wilayah, peta spasial berbasis GeoJSON, dan direktori layanan publik
- Layanan pengaduan warga, buku tamu, pencarian global, serta panel admin Filament

## Prasyarat Sistem

- PHP 8.2 atau lebih baru
- Composer 2
- Node.js 20 atau lebih baru dan npm
- SQLite untuk pengembangan lokal atau MySQL 8.0 maupun MariaDB 10.6 untuk produksi

## Langkah Instalasi

```bash
composer setup
php artisan migrate:fresh --seed
```

## Perintah Operasional Utama

```bash
# Jalankan server pengembangan lokal dan Vite secara bersamaan
composer dev

# Jalankan pengujian otomatis
composer test

# Kompilasi aset produksi
npm run build
```
