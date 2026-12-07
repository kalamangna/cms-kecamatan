# GEMINI.md

Panduan pengembangan dan operasional untuk repositori **CMS Kecamatan** Kabupaten Sinjai.

## Ringkasan Proyek

Aplikasi Laravel 12 + Filament v4 multi-tenant (`1` codebase, `1` basis data `cms_kecamatan`) yang melayani 9 kecamatan di Kabupaten Sinjai. Setiap kecamatan dipetakan melalui domain pada tabel `kecamatans` dengan isolasi data melalui `TenantContext`, middleware `ResolveKecamatan`, dan trait `BelongsToKecamatan`.

- **Peran Pengguna**: `super_admin` (akses seluruh 9 kecamatan dan cadangan) dan `admin_kecamatan` (terkunci pada kecamatan masing-masing).
- **Wilayah Binaan**: Modul `VillageDirectory` menyimpan daftar 80 desa dan kelurahan binaan beserta tautan portal resminya (`/wilayah`).
- **Layanan PATEN & TTE BSrE**: Pemohon mengisi identitas mandiri pada `/layanan`, diproses admin kecamatan hingga penandatanganan elektronik BSrE dan verifikasi `/verifikasi/{token}`.
- **SIMPEG Kecamatan**: `SimpegService::filterForKecamatan()` menyaring pegawai per `simpeg_unit_id` kecamatan dan mengecualikan pegawai kelurahan.
- **Tema Bawaan**: Warna utama bawaan `#6366f1` (`Indigo`) dengan tab pemilihan `Tema` pada `ManageSettings`.

## Perintah Penting

```bash
composer dev                                   # Server + queue + pail + vite
php artisan kecamatan:init --all               # Inisialisasi 9 kecamatan aktif
php artisan simpeg:sync                        # Sinkronisasi ASN kantor kecamatan
npm run build                                  # Kompilasi aset produksi (hanya sebelum push)
./vendor/bin/pint                              # Format kode PHP
php -d memory_limit=512M vendor/bin/phpunit    # Jalankan pengujian PHPUnit
```

## Standar Pengembangan

- **Bahasa**: Identifier kode, nama class, metode, variabel, dan tabel/kolom basis data menggunakan **Bahasa Inggris**. Komentar kode, `CHANGELOG.md`, dan pesan commit menggunakan **Bahasa Indonesia** (Conventional Commits: `Fitur:`, `Perbaikan:`, `Dokumentasi:`, `Perombakan:`).
- **Copywriting**: Lugas, to the point, tanpa tanda kurung `(...)` maupun garis miring `/` pada label atau copy UI. Gunakan `->locale('id')->translatedFormat(...)` untuk tanggal.
- **UI & CSS**: Gunakan token warna tema (`bg-primary`, `text-primary`), utilitas standar Tailwind v4, dukungan `dark:`, serta tautan eksternal dengan `target="_blank" rel="noopener noreferrer"`.
- **Larangan**: Jangan memodifikasi `.env`, `vendor/`, `node_modules/`, atau migrasi yang sudah dijalankan di produksi.
