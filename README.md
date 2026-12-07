# CMS Kecamatan Kabupaten Sinjai

Platform portal resmi dan layanan administrasi terpadu PATEN kecamatan multi-tenant berbasis Laravel 12 dan Filament v4.

## Fitur Utama

- **Arsitektur Multi-Tenant**: Satu basis kode dan satu basis data untuk banyak subdomain kecamatan dengan isolasi data, berkas, dan cache per kecamatan.
- **Profil dan Wilayah**: Sejarah, visi misi, karakteristik wilayah, direktori desa dan kelurahan binaan, aparatur kecamatan dengan bagan organisasi, lembaga, dan potensi kecamatan.
- **Informasi Publik**: Berita, pengumuman, galeri foto dan video, serta arsip dokumen dengan filter jenis, klasifikasi informasi, dan tahun.
- **Transparansi dan Statistik**: Statistik indikator kecamatan per tahun, Open Data, serta publikasi data.
- **Layanan Masyarakat PATEN**: Pengajuan surat dan rekomendasi kecamatan dengan tanda tangan elektronik BSrE, pelacakan tiket, verifikasi QR surat, register surat, pengaduan warga, buku tamu, dan halaman kontak.
- **Peta Spasial**: Peta interaktif sebaran fasilitas umum serta informasi desa dan kelurahan.
- **Panel Admin**: Pengelolaan konten, sinkronisasi aparatur dari SIMPEG, log audit, serta pencadangan basis data.

## Prasyarat Sistem

- PHP 8.2 atau lebih baru
- Composer 2.x
- Node.js 20+ dan npm
- SQLite untuk pengembangan lokal, atau MySQL 8.0+ / MariaDB 10.6+

## Instalasi Lokal

```bash
composer setup
php artisan migrate:fresh --seed
php artisan kecamatan:init --all
composer dev
```

Pengujian otomatis:

```bash
composer test
```
