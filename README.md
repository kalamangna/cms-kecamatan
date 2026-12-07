# CMS Kecamatan Kabupaten Sinjai

Platform portal resmi dan layanan administrasi terpadu berbasis multi-tenant untuk 9 kecamatan di Kabupaten Sinjai. Dibangun menggunakan Laravel 12 dan Filament v4 dengan isolasi data per domain kecamatan dalam satu basis data `cms_kecamatan`.

## Prasyarat Sistem

- PHP 8.2 atau lebih baru dengan ekstensi `gd`, `mbstring`, `pdo_mysql`, `sqlite3`, `xml`, dan `zip`
- Composer 2.x
- Node.js 20+ dan npm
- MySQL atau MariaDB untuk lingkungan produksi

## Instalasi

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan kecamatan:init --all
npm run build
```

## Konfigurasi Lingkungan Penting

- `DB_DATABASE=cms_kecamatan` — Basis data tunggal multi-tenant kecamatan
- `BSRE_MOCK=true` — Aktifkan simulasi TTE BSrE di lingkungan lokal dan nonaktifkan di produksi
- `SIMPEG_BASE_URL` — Endpoint API SIMPEG Pemkab Sinjai untuk sinkronisasi aparatur kecamatan
- `TELEGRAM_BOT_TOKEN` & `TELEGRAM_CHAT_ID` — Notifikasi audit dan pemantauan sistem

## Perintah Operasional Utama

```bash
composer dev                                   # Jalankan server, queue, log, dan Vite secara bersamaan
php artisan kecamatan:init --all               # Inisialisasi pengaturan dan 16 layanan standar 9 kecamatan
php artisan simpeg:sync                        # Sinkronkan aparatur kantor kecamatan dari API SIMPEG
./vendor/bin/pint                              # Format kode PHP sesuai standar Laravel Pint
php -d memory_limit=512M vendor/bin/phpunit    # Jalankan seluruh rangkaian pengujian PHPUnit
npm run build                                  # Kompilasi aset CSS dan JS produksi
```
