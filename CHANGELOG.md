# Catatan Perubahan

Semua perubahan penting pada proyek **CMS Kecamatan** dicatat pada berkas ini dengan mengikuti format [Keep a Changelog](https://keepachangelog.com/id-ID/1.0.0/) dan [Semantic Versioning](https://semver.org/).

## [1.12.1] - 2027-01-02

### Ditambahkan
- **Metadata Statis Kecamatan di JSON (`database/data/spatial.json`)**: Satukan `code`, `domain`, `simpeg_unit_id`, dan `capital_adm4_code` (`9/9` kecamatan) serta `adm4_code` dan `domain` (`80/80` desa/kelurahan) ke satu berkas JSON (`157 KB`).

### Diubah
- **Sumber Data Statis (`PublicWidgetService`, `KecamatanSeeder`, `VillageDirectorySeeder`)**: Hapus kedua konstanta peta `adm4` dan array PHP pada seeder, lalu baca seluruh data langsung dari `database/data/spatial.json`.
- **Halaman Berita (`posts/index`)**: Rapikan responsivitas mobile (`min-w-0 truncate`, `shrink-0 whitespace-nowrap` pada feed desa/kelurahan), kontras dark mode (`dark:text-primary-400`, `text-white` pada kartu pengumuman), `focus-visible:ring-2`, `min-h-11`, `aria-current="page"`, `tabular-nums`, ikon tab baru dengan `sr-only`, placeholder pencarian, teks tautan `Baca berita`/`Baca selengkapnya`, serta deskripsi empty state.

### Diperbaiki
- **Agregasi RSS Desa & Kelurahan (`SyncVillageFeedsCommand`)**: Ganti `mb_substr` dengan `Str::limit(180)`, wajibkan `<pubDate>` non-kosong, saring berita lebih dari 180 hari atau tanggal masa depan, ubah `Cache::forever` menjadi TTL 2 hari dengan `Cache::forget` saat kosong, dan batasi redirect HTTP maksimal 3 kali hanya untuk `http`/`https`.
- **Hitungan `Semua Berita` (`posts/index`)**: Ganti `$posts->total()` menjadi `$categories->sum('posts_count')` agar jumlah total tidak menyusut saat kategori difilter.

## [1.12.0] - 2027-01-02

### Ditambahkan
- **Berkas Data Spasial & Auto-Fill (`database/data/spatial.json`, `InitKecamatanCommand`, `VillageDirectorySeeder`)**: Simpan koordinat, kode pos terverifikasi, dan GeoJSON batas luar `9/9` kecamatan (dissolve dari 80 poligon) beserta poligon serta luas `80/80` desa/kelurahan dalam satu berkas JSON kompak (`151 KB`), lalu isi otomatis saat menjalankan `kecamatan:init` dan `db:seed`.
- **Sinkronisasi Nama Pimpinan (`SyncVillageHeadsCommand`, `routes/console`)**: Tambah perintah `kecamatan:sync-heads` (`--slug=`, `--dry-run`) yang terjadwal bulanan setiap tanggal 1 pukul 06:00 untuk memperbarui `VillageDirectory.head_name` dari endpoint telemetri portal desa/kelurahan tanpa menimpa dengan nilai kosong.
- **Agregasi Berita Desa & Kelurahan (`SyncVillageFeedsCommand`, `PostController`, `posts/index`, `routes/console`)**: Tambah perintah `kecamatan:sync-feeds` terjadwal tiap 6 jam untuk mengambil 6 berita terbaru RSS `/feed` (XML aman `LIBXML_NONET | LIBXML_NOCDATA`, validasi tautan `http`/`https`) dan menampilkannya pada sidebar `/berita` dari cache.

### Diubah
- **Pengelolaan Desa / Kelurahan (`VillageDirectoryForm`, `VillageDirectoriesTable`, `ListVillageDirectories`, `EditVillageDirectory`, `AuditLog`)**: Hapus input `geojson`, kunci kolom serta aksi struktural (`name`, `type`, `website_url`, `area_sq_km`, `is_active`, tambah, hapus) khusus untuk `super_admin`, tambahkan kolom `Luas`, validasi URL `http`/`https`, label dinamis `Lurah` atau `Kepala Desa`, dan seragamkan label model `AuditLog` menjadi `Desa / Kelurahan`.
- **Konfigurasi Token & SSL Transfer Pegawai (`OfficialTransferService`, `config/services`, `.env.example`)**: Gunakan blok config `official_transfer` (`OFFICIAL_TRANSFER_TOKEN` dengan fallback transisi ke `MONITORING_API_KEY`, dan `OFFICIAL_TRANSFER_VERIFY_SSL`).

### Diperbaiki
- **Urutan Transfer Antar Kelurahan (`OfficialTransferService`)**: Jalankan `transfer` ke kelurahan tujuan sebelum `revoke` di kelurahan lama agar pegawai tidak hilang bila permintaan tujuan gagal, serta perbaiki pesan error env menjadi `OFFICIAL_TRANSFER_TOKEN / MONITORING_API_KEY`.

## [1.11.12] - 2027-01-02

### Diubah
- **Nama Tab Admin (`ManageProfile`, `ManageSettings`)**: Ubah tab `Karakteristik & Wilayah` menjadi `Luas Wilayah` beserta pesan simpan di Profil Kecamatan, ubah `Pemerintahan` menjadi `Sambutan Camat`, serta seragamkan `Kontak & Alamat` dan `Surat & TTE`.

## [1.11.11] - 2027-01-02

### Diubah
- **Penyatuan Nama Kecamatan (`ManageSettings`, `InitKecamatanCommand`, `PublicWidgetController`, layanan PDF, tampilan publik)**: Hapus penulisan dan pembacaan key duplikat `district_name` dari tabel `settings`, lalu arahkan seluruh lokasi tersebut ke `village_name` (variabel token surat `{{district_name}}` di `LetterDocumentService` tetap diisi dari `village_name` agar templat lama tetap berfungsi).

### Diperbaiki
- **Metadata & Ekspor Register (`posts/show`, `LetterRegisterExportService`)**: Hapus duplikasi nama kecamatan pada `meta_keywords` artikel dan ganti pembacaan `$kecamatan?->district_name` yang tidak ada di tabel `kecamatans` menjadi `$kecamatan?->name`.

## [1.11.10] - 2027-01-02

### Diubah
- **Profil Wilayah (`ManageProfile`, `home`, `pages/profil`)**: Tetapkan satuan luas wilayah menjadi `km²`, hapus dropdown `village_area_unit` dan `village_topography`, tambah validasi angka desimal dan konversi titik ke koma saat simpan, serta ganti kartu `Topografi` pada `/profil` menjadi `Kepadatan` (`Jiwa/km²`).
- **Seeder & Inisialisasi (`SettingSeeder`, `InitKecamatanCommand`)**: Hapus entri bawaan `village_area_unit` karena satuan luas kini ditetapkan langsung pada tampilan dan form.
- **Filter Statistik Pengunjung (`TrackVisitor`)**: Saring User-Agent `webmonsinjai` dan `httpx` agar ping pemantauan serta pemindai otomatis tidak mencemari tabel `visitor_logs`.
- **Tautan PPID Induk (`layouts/app`, `pages/ppid`)**: Arahkan tautan `PPID Sinjai` langsung ke `https://ppidkab.sinjaikab.go.id/` tanpa membaca key `ppid_parent_portal_url` dan `ppid_parent_portal_label`.

### Dihapus
- **Kode Mati (`ManageSettings`, `SimpegService`, `routes/web`)**: Hapus method `getDistricts()`, `unset($data['tte_default_signer_official_id'])`, penghapusan `userway_widget_id`, pembacaan `$kecamatan->simpeg_keyword` pada sinkronisasi SIMPEG, serta ganti referensi `village_potentials` dan `kelurahan_potentials` di rute `/init` menjadi `kecamatan_potentials`.

## [1.11.9] - 2027-01-01

### Ditambahkan
- **Penjadwalan Sinkronisasi SIMPEG (`routes/console`)**: Jadwalkan `simpeg:sync` bulanan setiap tanggal 1 pukul `05:30` dengan `withoutOverlapping()`.

### Diubah
- **Pengaturan Admin (`ManageSettings`)**: Kunci seluruh field tab `Identitas Kecamatan` khusus `super_admin` (`disabled` dan `dehydrated(false)`), hapus tab `Integrasi SIMPEG` beserta field `simpeg_keyword` yang tidak memiliki kolom di tabel `kecamatans` (data `simpeg_unit_id` tetap dibaca `SimpegService` dari tabel `kecamatans`), serta hapus input `ppid_parent_portal_label` dan `ppid_parent_portal_url`.
- **Halaman PPID (`pages/ppid`)**: Samakan fallback tombol portal PPID induk ke `https://ppidkab.sinjaikab.go.id/` (`PPID Sinjai`).

## [1.11.8] - 2027-01-01

### Ditambahkan
- **Helper Media Sosial (`SocialLinkHelper`)**: Pusatkan daftar platform media sosial (`Facebook`, `Instagram`, `YouTube`, `TikTok`), validasi URL `http`/`https`, ikon, dan kelas warna brand untuk footer, halaman `/kontak`, serta JSON-LD `sameAs`.

### Diubah
- **Footer & Halaman Kontak (`layouts/app`, `kontak`)**: Sembunyikan ikon media sosial yang belum diatur pada footer, tampilkan kanal aktif lewat `@foreach` dengan `flex-wrap`, fokus keyboard `focus-visible:ring-2`, `aria-label` menyebut nama kecamatan dan `(buka di tab baru)`, warna ikon `text-slate-200` dengan hover warna brand resmi, serta hapus `mb-6` pada `<address>` saat tidak ada kanal aktif.
- **Validasi Tautan Media Sosial (`ManageSettings`)**: Tambah validasi `->url()->rule('url:http,https')->maxLength(255)` pada input Facebook, Instagram, YouTube, dan TikTok.

## [1.11.7] - 2027-01-01

### Diperbaiki
- **URL `hasMap` JSON-LD (`layouts/app`)**: Render URL Google Maps memakai `json_encode` agar query string tidak berubah menjadi `&amp;`.

## [1.11.6] - 2027-01-01

### Ditambahkan
- **Helper Format Alamat (`AddressHelper`, `AddressHelperTest`)**: Pusatkan format alamat singkat (`formatShort`) untuk kop PDF dan format wilayah serta kode pos (`formatRegion`) untuk footer dan halaman kontak dengan format `Kec.`.

### Diubah
- **Top Bar & Footer (`layouts/app`)**: Ganti alamat pada top bar menjadi tautan email (`mailto:`) dan telepon (`tel:`), pindahkan alamat lengkap dua baris ke kolom kiri footer tanpa deskripsi berulang di bawah logo, ubah judul nama kecamatan menjadi `<h2>`, dan ubah email serta telepon di kolom Kontak Kami menjadi tautan ramah sentuh (`min-h-10 sm:min-h-0`).
- **Peta & Halaman Kontak (`kontak`)**: Ganti iframe Google Maps menjadi Leaflet + OpenStreetMap dengan koordinat `village_latitude`/`village_longitude`, pin SVG dinamis, dark mode khusus tile, fallback saat peta gagal dimuat atau koordinat kosong, serta tombol sejajar **Buka Peta**/**Cari Lokasi** dan **Petunjuk Arah** ke Google Maps. Tampilkan alamat dua baris dalam `<address>`, sembunyikan kanal media sosial yang belum diatur, tambah `sr-only` pada tautan eksternal, naikkan kontras label ke `text-slate-600`, dan rapikan teks hero serta empty state.
- **Kop PDF Statistik (`statistics/index`)**: Sertakan kode pos lewat `AddressHelper::formatShort`.

### Diperbaiki
- **JSON-LD & Validasi Kontak (`layouts/app`, `kontak`)**: Bersihkan duplikasi `Kecamatan Kecamatan` pada `hasMap` global dan arahkan `hasMap`/`geo` ke koordinat bila valid, bersihkan `name` pada JSON-LD dengan `$mapOfficeTitle`, konsistenkan cek `postalCode` memakai `trim() !== ''`, validasi tautan `mailto:` dengan `FILTER_VALIDATE_EMAIL`, dan cek `$waNumber !== ''` sebelum membuat tautan `wa.me`.

## [1.11.5] - 2027-01-01

### Diubah
- **Format Kode Pos (`layouts/app`, `service-letter`)**: Tampilkan kode pos dengan label `Kode Pos` pada footer dan kop surat PDF, sama seperti halaman kontak.

## [1.11.4] - 2027-01-01

### Diperbaiki
- **Contoh Isian Alamat dan Kode Pos (`ManageSettings`)**: Ganti placeholder `Alamat Kantor` dan `Kode Pos` dengan contoh generik, karena placeholder lama memuat alamat dan kode pos nyata satu wilayah.

## [1.11.3] - 2027-01-01

### Diubah
- **Petunjuk Alamat Kantor (`ManageSettings`)**: Tambah teks bantu pada kolom `Alamat Kantor` yang meminta admin mengisi jalan dan kelurahan atau desa saja. Admin mengatur nama kecamatan dan kabupaten di tab `Identitas Kecamatan`.

## [1.11.2] - 2027-01-01

### Ditambahkan
- **Field Kode Pos (`ManageSettings`, `kontak`, `layouts/app`, `service-letter`)**: Tambah input opsional `village_postal_code` (`Kode Pos`, validasi `digits:5`, `inputmode="numeric"`) pada tab `Kontak & Lokasi`, serta tampilkan di halaman kontak, footer, kop surat PDF, dan JSON-LD `PostalAddress.postalCode` saat terisi.

## [1.11.1] - 2027-01-01

### Diubah
- **Penyeragaman Copy & Format Notifikasi Telegram (`AppServiceProvider`, `bootstrap/app.php`, `HasTelegramNotification`, `TelegramHelper`)**: Ganti baris emoji saja dengan label singkat (`Pengguna:`, `Peran:`, `IP:`, `Perangkat:`, `Akun:`, `Oleh:`, `Jenis:`, `Lokasi:`, `Pesan:`, `Alamat:`, `Dihapus:`, `Tersimpan:`, `Berkas:`, `Ukuran:`); format slug peran dengan `Str::headline()`; seragamkan judul (`BERHASIL MASUK`, `GAGAL MASUK`, `AKUN BARU`, `AKUN DIHAPUS`, `GANGGUAN SISTEM`, `PEMBERSIHAN BERHASIL`, `BACKUP BERHASIL`, `Lokal`); sesuaikan zona waktu footer dengan `config('app.timezone')`.

### Diperbaiki
- **Keamanan HTML, Cooldown, & Privasi Telegram (`AppServiceProvider`, `bootstrap/app.php`, `SystemMonitorNotification`, `HasTelegramNotification`)**: Tambahkan `shouldNotifyForException()` (cooldown lock file `300` detik) seperti `cms-desa`; escape seluruh nilai dinamis, judul, dan exception backup dengan `e()`; ganti `substr()` dengan `mb_substr()`; strip karakter kontrol `\x00-\x1F`/`\x7F` dari username `login_failed`; ganti `request()->fullUrl()` dengan `request()->url()`; tambah cooldown `login_failed` per IP (`180` detik via `Cache::add()`); catat kegagalan kirim Telegram dengan `Log::warning()`.

## [1.11.0] - 2027-01-01

### Ditambahkan
- **Ekspor CSV & JSON Audit Log (`ListAuditLogs`, `AuditLogResource`)**: Tambah tombol header `Ekspor` (`Unduh CSV`, `Unduh JSON`) khusus `super_admin` yang mengikuti filter dan pencarian aktif, memakai stream `cursor()`, BOM UTF-8, sanitasi formula CSV (melewati `'-'` tunggal), snapshot `$maxId`, notifikasi `Data ekspor kosong`, dan log audit `exported_audit_log` (`Ekspor Audit`).
- **Filter & Retensi Audit Log (`AuditLog`, `AuditLogResource`)**: Tambah trait `Prunable` (`RETENTION_DAYS = 180`), keterangan `Riwayat 180 hari terakhir.`, label zona waktu (`Waktu (WIB)`/`WITA`/`WIT`), serta filter `Pengguna`, `Aksi`, dan `Rentang Tanggal` lengkap dengan indikator tanggal bahasa Indonesia.
- **Cakupan & Keamanan Audit (`Setting`, `Official`, `Service`, `AppServiceProvider`, `Auditable`)**: Pasang trait `Auditable` pada `Setting`, `Official`, dan `Service`; abaikan `nip` pada `Auditable`; sensor nilai `Setting` sensitif (`[disembunyikan]`); catat percobaan `login_failed` (`Gagal Masuk`) tanpa karakter kontrol `\x00-\x1F`/`\x7F`; tambahkan `Log::warning()` pada kegagalan tulis log.

### Diubah
- **Penyederhanaan Tabel & Copy Audit Log (`AuditLogResource`, `Auditable`, `LetterDocumentService`, `ServiceRecapPdfService`, `AppServiceProvider`)**: Hapus modal detail beserta `detail.blade.php`; tampilkan `Alamat IP` (`FontFamily::Mono`) dan `Perangkat` secara default; simpan rincian `old_values`/`new_values` pada kolom toggleable `Perubahan`; seragamkan label `Aksi` (`Tambah Data`, `Ubah Data`, `Hapus Data`, `Masuk`, `Gagal Masuk`, `Keluar`, `Buat Draf`, `Ekspor Rekap`, `Ekspor Audit`, `TTE Berhasil`, `TTE Gagal`); pusatkan `MODEL_LABELS` (sesuai model kecamatan) dan `FIELD_LABELS` (termasuk `signer_nip`/`signer_rank`) pada `AuditLog`; selaraskan teks auth dan tanda tangan elektronik (`uji coba`, `Gagal tanda tangan elektronik`); tampilkan `-` pada kolom `Deskripsi` untuk `login`/`logout`.
- **Pembersihan Logika Cabut TTE (`ServiceRequest`, `LetterDocumentService`, `ServiceRecapPdfService`, `LetterRegisterExportService`, `letter-register`, `LetterVerificationController`, `ServiceRequestController`, `tte-status`, `layanan`, `verifikasi-surat`, `ServiceRequestTteTest`)**: Hapus konstanta `TTE_REVOKED`, atribut dan relasi `revoked_*`, method `revoke()`, kolom/ringkasan `Dicabut` pada register surat dan verifikasi, serta skenario tes pencabutan TTE. Migrasi database lama dan alur `OfficialTransfer` tidak diubah.

### Diperbaiki
- **Penulisan Audit Log Fail-Safe (`LetterDocumentService`, `ServiceRecapPdfService`)**: Bungkus seluruh `AuditLog::create()` pada proses surat, TTE, dan rekap ke helper `recordAudit()` dengan `try/catch (Throwable)` dan `Log::warning()` agar kegagalan tulis log tidak menghentikan proses utama.
- **Ketat Hak Akses Audit Log (`AuditLogResource`)**: Batasi `canViewAny()` hanya untuk peran `super_admin` dan tambahkan pengecekan `abort_unless(..., 403)` pada aksi ekspor.

## [1.10.4] - 2026-12-31

### Ditambahkan
- **Penanganan Gangguan Server BSrE (`BsreException`, `BsreService`, `EditServiceRequest`, `ServiceRecapAction`)**: Memisahkan kegagalan koneksi, batas waktu (`connectTimeout` maks. 10 detik), respons HTTP `>= 500`, dan respons non-PDF melalui penanda `isServerUnavailable`. Menampilkan notifikasi persisten berisi tombol `Buka Draf PDF` atau `Buka PDF Manual` agar petugas tetap dapat mencetak manual untuk tanda tangan basah, serta menyembunyikan teks HTML gateway mentah dan pesan `Throwable` internal.
- **Pratinjau Otomatis Setelah TTE (`EditServiceRequest`)**: Membuka berkas `signed` di tab baru otomatis setelah penandatanganan surat berhasil dan menambahkan tombol `Lihat Surat` pada notifikasi sukses sebagai cadangan bila browser memblokir popup.

### Diubah
- **Penyeragaman Kop, Kartu Tanda Tangan, & Footer PDF (`service-letter`, `service-recap`, `statistics/index`)**: Menyelaraskan dimensi kartu spesimen (`80px` QR cell, `72×72px` gambar QR), atribut pejabat (`Plt.`, pangkat, NIP), gaya amber mode simulasi, margin bawah aman `1.0cm`, serta format ekspor `jsPDF` A4 Landscape tabel statistik agar mengikuti kop surat resmi kecamatan.
- **Pembersihan Penanda Draf & Duplikasi Tanggal PDF**: Menghapus teks `Belum TTE` pada footer, menghapus teks `Draf belum bertanda tangan elektronik` agar ruang `58px` siap cetak tanda tangan basah, menghapus tanggal ganda di bawah nama penanda tangan, dan menghapus CSS mati pada `.draft-signature-space`.
- **Peringkasan Copy Mode Simulasi BSrE**: Menyingkat peringatan simulasi di footer PDF (`SIMULASI TTE: Tanpa sertifikat resmi BSrE/BSSN.`), label kartu (`Simulasi TTE (uji coba):`), modal TTE/Rekap, tab `Surat TTE`, Pengaturan, dan halaman verifikasi rekap.
- **Penghapusan Aksi `Cabut TTE` di UI (`EditServiceRequest`, `ServiceRequestsTable`, `LetterDocumentService`)**: Menghapus tombol `Cabut TTE` dari halaman edit permohonan dan menyesuaikan pesan penghapusan massal serta penandatanganan ganda (data historis `revoked` tetap terbaca).
- **Pemusatan Helper Status & Guard Permohonan (`ServiceRequest`, `ServiceRequestsTable`, `ServiceRequestForm`, `tte-status`)**: Memusatkan `STATUS_LABELS`, `TTE_STATUS_LABELS`, `statusColor()`, `tteStatusLabel()`, dan `tteStatusColor()`; mewajibkan `admin_response` saat status `Ditolak`; mengunci `status` di server saat `isTteSigned()`; menambahkan peringatan status `Selesai` manual di modal `Tandatangani`.

### Diperbaiki
- **Nomor Halaman `Halaman 1 dari 0` & Alignment Footer (`LetterDocumentService::stampPageNumbers()`)**: Mengganti CSS `counter(pages)` pada `position: fixed` dengan `canvas->page_script()` dan menyelaraskan baseline vertikal nomor halaman (`- 9.75pt`) agar sejajar tepat dengan baris bawah footer pada surat maupun rekap.
- **Tepi Kartu Ringkasan Rekap (`service-recap.blade.php`)**: Mengganti `border-spacing: 6px 0` dengan `border-collapse: collapse` dan `.summary-card-cell` agar tepi luar kartu `TOTAL` dan `SUDAH TTE` sejajar dengan tabel data.
- **Transisi Status & Audit Nomor Surat (`LetterDocumentService`, `ServiceRequest`)**: Memajukan `status` `Menunggu` ke `Diproses` saat membuat draf, memakai `$freshRequest` pada `signWithBsre()` agar `AuditLog` mencatat nomor surat terbaru, dan mencegah pesan WA `DICABUT` menimpa status `Diproses`/`Ditolak` pada data historis `revoked`.

## [1.10.3] - 2026-12-31

### Diubah
- **Header Aksi Permohonan Layanan (`ListServiceRequests`, `ServiceRecapAction`)**: Menghapus tombol `Unduh Rekap PDF` (`exportRegisterPdf`) dan `Unduh Rekap Excel` (`exportRegisterExcel`) beserta `getRegisterFilterFormSchema()` agar hanya tersisa satu tombol `Rekap PDF` seragam dengan `cms-desa`.

## [1.10.2] - 2026-12-31

### Diubah
- **Nama Berkas PDF Rekap & Surat (`ServiceRecapPdfService`, `ServiceRecapPdfController`, `LetterDocumentService`)**: Mengganti slug modul Inggris pada nama unduhan rekap menjadi bahasa Indonesia beserta rentang tanggal dan akhiran `-tte` sebelum `.pdf`, serta memangkas tanda hubung berlebih hasil `Str::limit()` pada nama surat layanan.

## [1.10.1] - 2026-12-31

### Diubah
- **Placeholder Form Publik & Pencarian (11 halaman)**: Menghapus contoh teks umum pada form buku tamu, pengaduan, PPID, survei IKM, dan pengajuan layanan; menyeragamkan format NIK (`16 digit angka`) dan email (`nama@email.com`); menyeragamkan pencarian menjadi `Cari <objek>`; serta menaikkan kontras ke `placeholder-slate-500 dark:placeholder-slate-400`.
- **Placeholder Form Panel Admin (26 berkas Filament)**: Menghapus contoh umum, angka, rupiah, dan kata sandi pada form pengaturan, profil, login, layanan, direktori desa, indikator statistik, dan konten; mempertahankan format khusus serta label `Pilih ...` pada `Select`.

## [1.10.0] - 2026-12-31

### Ditambahkan
- **Rekap PDF per Layanan dengan TTE BSrE**: Menambahkan aksi `Rekap PDF Layanan` di `ServiceRequests` (tanpa menghapus rekap register surat lama) serta `Rekap PDF` di `Complaints`, `InformationRequests`, `ServiceSurveys`, dan `GuestBooks` dengan filter rentang tanggal, pratinjau inline A4 landscape (maks. 500 baris), penyamaran data pribadi sesuai UU PDP, indikator SLA PPID dan skor IKM, serta log audit `exported_recap`.
- **Arsip Multi-Tenant & Verifikasi Rekap TTE**: Menambahkan tabel `service_recap_documents` dengan kolom `kecamatan_id`, model `ServiceRecapDocument` ber-trait `BelongsToKecamatan`, penyimpanan PDF privat per tenant, opsi tanda tangan elektronik BSrE, dan verifikasi QR publik di `/verifikasi/{token}` tanpa data pribadi pemohon.

### Diubah
- **Format & Penulisan PDF**: Menyelaraskan `service-recap.blade.php` dengan kop surat kecamatan dan penomoran halaman; menambahkan `page-break` guard, `alt` logo dinamis, perbaikan kontras cetak, dan penyederhanaan kalimat aktif di `service-letter.blade.php` dan `service-recap.blade.php`.
- **Halaman Verifikasi Publik (`verifikasi-surat.blade.php`)**: Menambahkan dukungan verifikasi rekap, label zona waktu (`WIB`/`WITA`/`WIT`), peringatan mode simulasi BSrE, `break-words` untuk nama panjang, dan `select-all` pada hash SHA-256.
- **Label Log Audit (`AuditLogResource.php`)**: Memetakan event `exported_recap` menjadi label `Ekspor Rekap` dengan lencana `info`.

### Diperbaiki
- **Penanganan Galat & File Orphan Rekap TTE**: Menghapus berkas PDF privat secara otomatis di `ServiceRecapPdfService::signWithBsre()` bila penyimpanan ke basis data gagal, serta menyembunyikan pesan galat internal pada notifikasi `ServiceRecapAction`.

## [1.9.1] - 2026-12-31

### Diperbaiki
- **Kedip Border & Shadow Saat Ganti Tema (`layouts/app.blade.php`)**: Menambahkan class sementara `html.theme-switching` (`transition: none !important`) selama pergantian tema di `toggleTheme()` dengan *reflow* dan pelepasan setelah 2 `requestAnimationFrame` agar warna latar, border, dan shadow berubah serentak tanpa animasi tertinggal.

## [1.9.0] - 2026-12-31

### Ditambahkan
- **Indeks `audit_logs` (`2026_12_31_171000_add_indexes_to_audit_logs_table`)**: Menambahkan indeks `created_at` dan `event` pada tabel `audit_logs` untuk mempercepat pengurutan dan pemfilteran log audit.
- **Aksesibilitas Grafik Publik (`home`, `statistics`)**: Menambahkan `role="img"` dan `aria-label` deskriptif pada kontainer grafik ApexCharts.

### Diubah
- **Optimasi Performa Panel Admin Filament**:
  - `VisitorChartWidget`, `VisitorStatsOverviewWidget`, `VisitorDeviceChartWidget`: Mengganti loop query per hari menjadi agregat `whereBetween` + `GROUP BY visit_date`, mengganti `whereYear`/`whereMonth` ke `whereBetween`, memakai `toBase()`, meng-cache 5 menit dengan isolasi `TenantContext::cacheKey()`, dan menambahkan `$maxHeight = '320px'` pada grafik tren kunjungan.
  - `ManageSettings`: Menambahkan helper `fetchWilayahJson()` yang hanya meng-cache respons sukses tidak kosong (24 jam) dan memakai ulang cache provinsi/kabupaten mentah.
  - `ServiceRequestsTable`: Memeriksa digit nomor telepon langsung pada `visible()` tombol WhatsApp agar tidak memanggil `buildWhatsAppNotification()` dua kali per baris.
- **Responsivitas Panel Admin Filament**:
  - Menjadikan kolom sekunder `toggleable(isToggledHiddenByDefault: true)` pada `ServiceRequestsTable`, `ServiceSurveysTable`, `InformationRequestsTable`, dan `OfficialsTable`.
  - Menambahkan `labeled-from="sm"` pada tombol `Lihat Website` di topbar (`AdminPanelProvider`) dan menaikkan `min-height` tautan WhatsApp di `ServiceRequestForm` menjadi `44px`.
- **Perapian Grafik & Tombol Tema (`statistics`, `home`, `layouts/app`)**:
  - Menambahkan `MutationObserver` (`attributeFilter: ['class']`) pada grafik `statistics` agar mengikuti perubahan dark mode, menyetel tinggi eksplisit `380`, memakai warna tetap kontras pada mode `compareYear`, menambahkan `defer` pada script CDN ApexCharts, dan mengganti `parseInt(val)` dengan `Number(val)`.
  - Menghapus animasi `active:scale-95 transition-all duration-200` pada tombol switch dark/light mode desktop dan mobile di `layouts/app.blade.php`.

### Diperbaiki
- **Bug Unit Tooltip & XSS Tabel Statistik (`statistics/index.blade.php`)**: Menggunakan `opts.dataPointIndex` saat menampilkan satu tahun atau mode perbandingan pada grafik bar/line, serta menambahkan `escapeHtml()` dan validasi warna hex `safeColor()` sebelum menyisipkan data ke `innerHTML`.
- **Antrean Callback Loader ApexCharts (`home.blade.php`)**: Menyimpan callback `loadApexCharts()` dalam antrean `apexChartsCallbacks` hingga `script.onload` selesai dan mereset state saat `script.onerror`.

## [1.8.1] - 2026-12-31

### Diperbaiki
- **Ikon Switch Dark Mode (`layouts/app.blade.php`)**: Mengganti kontrol tampil/sembunyi `x-show`/`x-cloak` pada ikon matahari dan bulan dengan CSS `html.dark` (`theme-icon-light`, `theme-icon-dark`) agar ikon tidak berkedip saat berpindah halaman dan tidak tertimpa aturan `display` Font Awesome.
- **Sinkronisasi State & Label Tombol Tema (`layouts/app.blade.php`)**: Memindahkan state `dark` dan fungsi `toggleTheme()` (dengan `try/catch` pada `localStorage`) ke `<nav x-data>` agar `aria-label` dan `title` tombol desktop serta mobile tetap sinkron saat ukuran layar berubah.

## [1.8.0] - 2026-12-31

### Ditambahkan
- **Pengaturan Kelembagaan PPID (`ManageSettings`, `PageController`, `ppid.blade.php`)**: Menambahkan tab `PPID` untuk SK Tim PPID (nomor dan berkas PDF maks 5 MB), tautan portal PPID induk dinamis, profil/struktur PPID, maklumat pelayanan, SOP permohonan/keberatan/sengketa, serta daftar informasi dikecualikan dan ringkasan uji konsekuensi. Halaman `/ppid` kini menampilkan ringkasan dokumen DIP dan status permohonan tahun berjalan tanpa data pribadi pemohon.
- **SLA 10 Hari Kerja PPID (`InformationRequest`, `InformationRequestsTable`, `InformationRequestController`)**: Menambahkan perhitungan jatuh tempo `dueAt()` (10 hari kerja), status keterlambatan `isOverdue()`, kolom badge `Jatuh Tempo SLA` di panel admin, dan field `due_at`/`is_overdue` pada respons lacak tiket.
- **Persetujuan Privasi Eksplisit (`layanan.blade.php`, `ppid.blade.php`, `ServiceRequestController`, `InformationRequestController`)**: Menambahkan checkbox `privacy_consent` wajib dengan validasi `accepted`, `aria-invalid`, dan pesan galat di bawah kolom terkait.
- **Audit Trail Aman UU PDP (`Auditable`, `ServiceRequest`, `Complaint`, `InformationRequest`)**: Mengaktifkan pencatatan `Auditable` pada layanan, pengaduan, dan PPID sekaligus menyaring kolom sensitif (`nik`, `kk_number`, `head_nik`, `phone`, `applicant_*`, `email`, `address`, `electricity_id`, `photo_kk`, `form_data`, `letter_payload`, token/hash TTE, serta awalan `illness_*`, `disability_*`, dan `income_*`).

### Diubah
- **Penyimpanan Privat Berkas Jawaban PPID (`InformationRequestForm`, `InformationRequestController`, `InformationRequest`)**: Memindahkan unggahan baru `response_file` ke disk `local` (`private`) dengan fallback baca disk `public` untuk berkas lama, header `Cache-Control: no-store, private` serta `X-Content-Type-Options: nosniff`, dan penghapusan berkas fisik saat record dihapus.
- **Tautan Footer & Aksesibilitas Tab PPID (`layouts/app.blade.php`, `ppid.blade.php`)**: Menautkan link PPID footer ke pengaturan portal PPID induk (fallback tetap ke `PPID Sinjai`), menambahkan teks `sr-only` `(buka di tab baru)` pada 5 tautan eksternal footer, serta melengkapi tab PPID dengan `id`, `aria-controls`, `role="tabpanel"`, `aria-labelledby`, `tabindex`, `aria-live`, dan navigasi panah keyboard.
- **Sinkronisasi `sitemap.xml` & `robots.txt` (`SitemapController`, `sitemap.blade.php`)**: Menambahkan `/agenda` dan `/survei`, memakai `lastmod` aktual untuk `/pengumuman` dan `/publikasi`, serta menambahkan `Disallow` untuk `/verifikasi/`, `/cari`, dan endpoint lacak/unduh.

### Diperbaiki
- **Tahun Default Dataset Dinamis (`DatasetForm`)**: Mengganti placeholder dan default tahun hardcoded `2026` dengan `date('Y')`.
- **Hardcode Portal PPID Daerah (`ppid.blade.php`)**: Menghapus tautan hardcoded `Portal PPID Sinjai` pada halaman `/ppid` dan menggantinya dengan tautan dinamis dari pengaturan.
- **Pembaruan Tes Otomatis (`tests/Feature/*`)**: Menyesuaikan `InformationRequestTest`, `ServiceStandardizationTest`, `ServiceRequestTteTest`, `ServiceRequestAttachmentTest`, dan `PublicFormSecurityTest`.

## [1.7.4] - 2026-12-31

### Diubah
- **Penyesuaian Tampilan & Kejelasan Halaman Publik (`resources/views/`)**: Menyeragamkan target sentuh minimal `44px`, kontras WCAG AA `4.5:1`, angka `tabular-nums`, viewport `dvh`, meta description, breadcrumb, halaman direktori desa (`villages/index`), serta teks tombol, tab, dan empty state di seluruh halaman publik.
- **Panel Admin Filament (`app/Filament/`, `AdminPanelProvider`, `resources/views/filament/`)**: Menjadikan grid, tab, dan `CheckboxList` responsif di ponsel, menambahkan `tel()` dan `inputmode`, menghapus `helperText` dan deskripsi section redundan, menerjemahkan event `AuditLogResource`, serta menyeragamkan label `Draf`, `Username`, dan `Alamat IP`.
- **Komponen Reusable**: Memperbarui `page-header`, `empty-state`, `success-modal`, `public-info-widget`, `agendas/partials/card`, `attachments-list`, dan `tte-status` untuk semantik heading, fokus keyboard, pengumuman `aria-live`, dan prosa yang lebih ringkas.
- **Pembersihan Prosa**: Menghapus filler, kalimat pasif, dan em-dash pada teks antarmuka publik dan admin.

### Diperbaiki
- **Bug Scroll-Lock & Fokus Modal (`potensi`, `institutions`, `officials`, `galleries`, `home`, `pages/layanan`)**: Mengikat kunci scroll ke `modalOpen`, memulihkan fokus saat dialog ditutup, memakai rasio `aspect-video` murni di modal potensi, memperbaiki typo kelas `shadow-2xl-all` dan `object-contain` di lightbox aparatur, serta melonggarkan batas tinggi video di layar landscape.
- **Ikon Tidak Termuat di Admin (`ServiceRequestForm`, `ComplaintForm`, `InformationRequestForm`)**: Menghapus ikon Font Awesome yang tidak dimuat di Filament dan beralih ke gaya `color-mix` / `light-dark` ramah mode gelap dengan escaping `e(...)`.
- **Default Tingkat Jabatan (`OfficialForm`)**: Menghapus `default(4)` pada `Tingkat Jabatan` agar admin memilih tingkat secara eksplisit.
- **Keamanan Login & Sesi Idle (`Login`, `AdminPanelProvider`)**: Menghapus `tabindex="1"` positif, mengganti placeholder `admin`, menambahkan `autocomplete="username"`, menampilkan peringatan `?timeout=1` saat logout idle, dan mencegah duplikasi awalan `Kecamatan `.
- **Aset Tidak Terpakai & Gerakan Hover**: Menghapus `public/img/bupati_wakil_sinjai.png` dan `public/img/meta.png`, menghapus efek gerak hover pada tombol dan tautan, serta mengunci SHA commit skrip `a11y-sinjaikab`.

## [1.7.3] - 2026-12-28

### Diperbaiki
- **Jarak & Struktur Wrapper Beranda (`home.blade.php`)**: Memindahkan `<x-public-info-widget />` ke luar wrapper `<div>` **Galeri** (menjaga lightbox modal di dalam `x-data` galeri) agar tombol **Semua Galeri** memiliki padding bawah normal sebelum **Informasi Terkini** dan menghilangkan *double padding* di bagian bawah halaman.

## [1.7.2] - 2026-12-28

### Diperbaiki
- **Widget Informasi Publik (`public-info-widget.blade.php`)**: Memulihkan isi komponen widget cuaca, gempa, dan jadwal shalat yang terhapus pada rilis `1.7.1` sekaligus mempertahankan perbaikan grid `grid-cols-3 sm:grid-cols-5`, ukuran label `text-[11px]`, dan kontras `text-slate-500 dark:text-slate-400`.

## [1.7.1] - 2026-12-28

### Ditambahkan
- **Ikon Aplikasi & Warna Tema Browser (`layouts/app.blade.php`)**: Menambahkan `<link rel="apple-touch-icon">` serta `<meta name="theme-color">` terpisah untuk mode terang (tervalidasi hex dari `primary_color`, fallback `#6366f1`) dan mode gelap (`#020617`).
- **Sistem Desain (`DESIGN.md`, `.impeccable/design.json`)**: Menambahkan dokumentasi sistem desain berbasis palet default `indigo` lengkap dengan frontmatter YAML dan snippet komponen terisolasi.

### Diperbaiki
- **Metadata & Perlindungan Indeksasi (`layouts/app.blade.php`, `verifikasi-surat.blade.php`, `errors/404.blade.php`, `posts/index.blade.php`)**: Membaca `@yield('meta_robots')` pada layout utama (default `index, follow`) agar `/cari` memakai `noindex, follow`, menambahkan `noindex, follow` saat filter `?search=` aktif di `/berita`, serta menambahkan `noindex, nofollow` pada halaman token verifikasi surat dan halaman `404` beserta `meta_description`.
- **Aksesibilitas, Kontras, & Performa UI (`resources/css/app.css`, `resources/views/*`)**: Menambahkan tautan *skip-to-content* (`#main-content`), `alt="Logo Kabupaten Sinjai"`, aturan `@media (prefers-reduced-motion: reduce)`, pin versi `@alpinejs/intersect@3.14.1`, `loading="lazy"` pada gambar konten dan modal, `alt="" aria-hidden="true" fetchpriority="high"` pada latar hero berita, cincin fokus keyboard dan `:aria-pressed` pada toggle grafik `/statistik`, 67 peningkatan kontras `text-slate-400 dark:text-slate-500` ke `text-slate-500 dark:text-slate-400`, 93 peningkatan teks mikro ke `text-[11px]`, serta migrasi warna hex `.prose` ke token `var(--color-slate-*)`.
- **Responsivitas Layar Sentuh & Copy UI (`public-info-widget`, `galleries`, `home`, `layouts/app`, `agendas`, `pengaduan`)**: Mengubah grid jadwal shalat ponsel menjadi `grid-cols-3 sm:grid-cols-5`, mencegah auto-zoom Safari iOS pada input (`min-h-11 text-base sm:text-sm`), menampilkan caption galeri di layar sentuh tanpa hover, memperbesar target sentuh tautan footer mobile, menyeragamkan label `Dasbor`, `Keluar`, `Masuk`, dan `Statistik Kecamatan`, memadatkan pesan status pengaduan, serta menambahkan tombol reset pencarian pada empty state agenda.
- **Ketahanan Widget Jadwal Shalat (`PublicWidgetService`)**: Menaikkan batas waktu API MyQuran dari 2 detik ke 5 detik dan menyimpan cadangan jadwal terakhir selama 7 hari agar kartu Jadwal Shalat tetap tampil saat API sempat timeout.

## [1.7.0] - 2026-12-17

### Ditambahkan
- **Modul Agenda & Kalender Kegiatan (`Agenda`, `AgendaResource`, `AgendaController`, `/agenda`)**: Menambahkan manajemen agenda dan kalender kegiatan kecamatan multi-tenant (`kecamatan_id`) pada panel admin Filament serta halaman publik `/agenda` dengan kalender bulanan interaktif, daftar agenda, filter agenda tahunan, pencarian, status waktu (`Berlangsung`, `Akan Datang`, `Selesai`), ekspor `.ics`, Google Calendar, bagikan WhatsApp, dan blok **Agenda Terdekat** di beranda.

### Diubah
- **Perapian Kartu Dokumen (`Document`, `documents/index.blade.php`)**: Memindahkan mapping gaya file, ukuran berkas, dan badge klasifikasi PPID ke model `Document`, membatasi badge kartu maksimal 2 pill, serta menambahkan tombol pratinjau **Lihat** untuk berkas PDF.

## [1.6.4] - 2026-12-16

### Diubah
- **Standarisasi Dokumentasi (`README.md`)**: Menyelaraskan struktur `README.md` menjadi empat bagian baku yaitu `Fitur Utama`, `Prasyarat Sistem`, `Langkah Instalasi`, dan `Perintah Operasional Utama`.

## [1.6.3] - 2026-12-16

### Ditambahkan
- **Auto Logout Idle Panel Admin (`AdminIdleTimeout`, `AdminPanelProvider`, `config/session.php`, `AdminIdleTimeoutTest`)**: Menambahkan middleware batas waktu idle sesi admin (`ADMIN_IDLE_TIMEOUT=30` menit), pemantau aktivitas lintas tab berbasis `localStorage` di sisi klien, serta notifikasi `Sesi admin berakhir` saat otomatis keluar ke halaman login.

## [1.6.2] - 2026-12-16

### Ditambahkan
- **Media Sosial TikTok (`ManageSettings`, `app.blade.php`, `kontak.blade.php`)**: Menambahkan pengaturan `TikTok URL` (`social_tiktok`) di panel admin, ikon footer, halaman kontak, serta pembaruan `sameAs` skema JSON-LD agar menyertakan YouTube dan TikTok.
- **Video Facebook & YouTube Shorts di Galeri (`Gallery`, `GalleryForm`, `GalleryVideoTest`)**: Menambahkan dukungan tautan video Facebook (`facebook.com` dan `fb.watch`), YouTube Shorts (`youtube.com/shorts/...`), validasi sumber tautan video, serta unggahan thumbnail opsional untuk video.

### Diperbaiki
- **Filter & Tampilan Galeri (`GalleryController`, `galleries/index.blade.php`, `home.blade.php`)**: Mengubah filter `Semua`, `Foto`, dan `Video` di `/galeri` menjadi filter sisi server (`?type=foto` dan `?type=video`) agar akurat lintas halaman paginasi, memusatkan ekstraksi URL embed di model `Gallery`, menghapus `text-[10px]`, serta menyeragamkan tombol filter.

## [1.6.1] - 2026-12-15

### Diperbaiki
- **Resolusi Tenant Halaman 404 (`bootstrap/app.php`)**: Memindahkan `ResolveKecamatan` ke global middleware agar konteks kecamatan tetap terdeteksi saat rute tidak ditemukan dan halaman 404 tidak menampilkan data tenant lain dari cache global.

## [1.6.0] - 2026-12-14

### Ditambahkan
- **Formulir Permohonan Informasi PPID (`/ppid`)**: Menambahkan modul pengajuan permohonan informasi publik daring terisolasi per `kecamatan_id` (`InformationRequest`, `InformationRequestController`, tabel `information_requests`), pelacakan status tiket `PPID-YYYYMMDD-XXXXXX` tanpa mengekspos data pribadi pemohon, pengunduhan berkas jawaban digital, serta resource admin Filament `InformationRequestResource` di grup Layanan (`InformationRequestTest`).

### Diperbaiki
- **Halaman PPID & Arsip Dokumen (`ppid.blade.php`, `documents/index.blade.php`)**: Menempatkan formulir permohonan dan pelacakan di atas klasifikasi informasi, menambahkan pengingat pemeriksaan `Arsip Dokumen` sebelum mengisi formulir, menambahkan baris ajakan `Ajukan Informasi` menuju `/ppid` di bawah daftar dokumen, menghapus ukuran teks arbitrer, serta menyempurnakan tampilan mode gelap.
- **Konsistensi Tombol Publik**: Menyeragamkan tombol aksi utama pada halaman `ppid`, `buku_tamu`, `pengaduan`, `layanan`, `cari`, `faq`, dan `dokumen` (`min-h-11`, `rounded-xl`, `text-sm font-bold`, `disabled:cursor-not-allowed`, dan `focus-visible:ring-offset-2`).

## [1.5.2] - 2026-12-14

### Diperbaiki
- **Label Lokasi Cuaca BMKG (`PublicWidgetService`)**: Menampilkan nama kecamatan (`Kecamatan <nama>`) tanpa nama desa/kelurahan ibu kota kecamatan pada widget prakiraan cuaca.

## [1.5.1] - 2026-12-14

### Ditambahkan
- **Daftar & Filter Status Pengaduan Publik (`/pengaduan`)**: Menambahkan tab `Daftar Pengaduan` lengkap dengan ringkasan jumlah dan filter status (`Semua`, `Menunggu`, `Diproses`, `Selesai`), pagination, serta penyembunyian identitas dan nomor tiket pelapor demi privasi (`ComplaintController`, `pengaduan.blade.php`, `ComplaintFilterTest`).

### Diperbaiki
- **Halaman Lihat Survei Kepuasan (`ServiceSurveyInfolist`)**: Memperbaiki tata letak section agar tampil lebar penuh di Filament v4 (`columns(1)` + `columnSpanFull()`), menambahkan badge `Nilai IKM`, serta pewarnaan skor 9 unsur pelayanan.
- **Form Publik & Validasi Survei (`layanan.blade.php`, `survei.blade.php`, `buku_tamu.blade.php`, `ServiceSurveyController`)**: Merapikan responsivitas tab, menyeragamkan catatan privasi, menghapus ukuran teks arbitrer, menyederhanakan copy modal pengajuan, serta mewajibkan pilihan layanan pada form survei (hanya `Saran dan Masukan` yang opsional).
- **Filter Notifikasi Error CLI (`bootstrap/app.php`)**: Mengecualikan error dari sesi CLI interaktif (`tinker` dan `php -r`) agar tidak mengirim alert `SYSTEM ERROR` palsu ke Telegram.

## [1.5.0] - 2026-12-14

### Ditambahkan
- **Survei Kepuasan Masyarakat (`/survei`)**: Menambahkan modul SKM standar 9 unsur PermenPAN-RB Nomor 14 Tahun 2017 terisolasi per `kecamatan_id`, lengkap dengan perhitungan Nilai IKM, Mutu Pelayanan, profil responden, dan resource admin Filament `ServiceSurveyResource`.
- **Widget Informasi Harian Beranda**: Menambahkan widget Cuaca BMKG (pemetaan statis kode wilayah `adm4` ibu kota kecamatan di Kabupaten Sinjai), Gempa Terkini BMKG (`WITA`), dan Jadwal Shalat melalui endpoint asinkron `/api/widgets/public-info`.

### Diperbaiki
- **Navigasi Publik & Peta Situs (`app.blade.php`, `peta_situs.blade.php`)**: Menambahkan `aria-current="page"` pada tautan aktif desktop, menyelaraskan garis bawah aktif dropdown (`py-2`), memperbaiki label tombol tema desktop, serta menautkan `/survei` di menu Layanan dan Peta Situs.

## [1.4.7] - 2026-12-12

### Diperbaiki
- **Tema Gelap Kontrol Peta (`peta.blade.php`)**: Menambahkan tema gelap untuk kontrol zoom/layer, attribution, dan tooltip Leaflet pada halaman `/peta`.

## [1.4.6] - 2026-12-12

### Diperbaiki
- **Proporsi Ukuran Popup Peta (`peta.blade.php`)**: Menyesuaikan ukuran popup peta desa/kelurahan (`maxWidth: 260`, `min-w-44`, margin `.leaflet-popup-content` `12px 16px`, judul `text-sm`, dan teks isi `text-xs`) agar nyaman dibaca.

## [1.4.5] - 2026-12-12

### Diperbaiki
- **Perapian Ukuran Popup Peta (`peta.blade.php`)**: Memperkecil ukuran dan margin popup polygon desa/kelurahan (`maxWidth: 230`, margin `.leaflet-popup-content` `10px 14px`) agar lebih ringkas dan proporsional.

## [1.4.4] - 2026-12-12

### Diperbaiki
- **Penyatuan Logika Zoom Peta (`peta.blade.php`)**: Klik polygon dan klik daftar wilayah kini memakai satu fungsi `selectVillage()` dengan zoom, posisi popup di titik tengah polygon, dan penyorotan daftar yang sama, serta popup tidak lagi berebut dengan animasi zoom karena `autoPan` dinonaktifkan.

## [1.4.3] - 2026-12-12

### Diperbaiki
- **Halaman Peta Spasial (`peta.blade.php`)**: Menghapus kartu `Detail Wilayah` yang menduplikasi isi popup sehingga rincian kepala desa atau lurah, luas, dan penduduk hanya tampil di popup polygon, menambahkan auto-scroll daftar wilayah ke item yang dipilih, serta menyembunyikan kotak outline fokus pada polygon saat diklik.

## [1.4.2] - 2026-12-12

### Diperbaiki
- **Interaksi Zoom, Tooltip, Auto-Scroll, dan Popup Peta (`/peta`)**: Menambahkan tooltip *hover* dan efek sorot pada polygon desa/kelurahan, pembatasan `maxZoom: 15` serta `padding` saat fokus wilayah, tombol Reset Zoom, `scrollWheelZoom` pintar (aktif saat diklik), auto-scroll halus ke peta di layar mobile/tablet, serta perapian isi popup (label `Kepala Desa`/`Lurah`, luas wilayah, dan kontras tautan mode gelap).

## [1.4.1] - 2026-12-12

### Diubah
- **Penyatuan Sumber Polygon Peta (`ManageProfile`, `peta.blade.php`)**: Menghapus field `village_geojson`, `village_latitude`, dan `village_longitude` dari halaman `Profil Kecamatan` serta layer terpisah pada `/peta` sehingga peta kecamatan terpusat dari gabungan polygon masing-masing desa dan kelurahan di `Daftar Desa dan Kelurahan`.

## [1.4.0] - 2026-12-12

### Ditambahkan
- **Polygon GeoJSON Wilayah Kecamatan dan Desa/Kelurahan (`ManageProfile`, `VillageDirectory`, `VillageDirectoryForm`, `VillageDirectoriesTable`, `peta.blade.php`, migrasi `add_geojson_to_village_directories_table`)**: Menambahkan input `village_latitude`, `village_longitude`, dan `village_geojson` pada tab *Karakteristik & Wilayah* di `Profil Kecamatan`, menambahkan kolom dan input `geojson` beserta status `Terpetakan` / `Belum` per desa/kelurahan, serta merender polygon berwarna dan interaktif di halaman `/peta` dengan label adaptif (`Desa`, `Kelurahan`, atau `Desa dan Kelurahan`).

### Dihapus
- **Modul Fasilitas Umum (`PublicFacility`, `PublicFacilityPolicy`, `PublicFacilityResource`, migrasi `drop_public_facilities_table`)**: Menghapus modul dan tabel `public_facilities` beserta tab `Fasilitas Umum` dari halaman `/peta` agar peta kecamatan berfokus pada batas wilayah kecamatan serta desa dan kelurahan.

## [1.3.4] - 2026-12-11

### Diperbaiki
- **Modal Struktur Organisasi (`officials/index.blade.php`)**: Mengaktifkan tombol bagan di layar mobile, memasang handler *drag-to-pan*, melengkapi `aria-labelledby`, menambahkan state `isExporting` pencegah klik ganda ekspor PDF, serta merapikan tata letak header modal mobile.
- **Filter FAQ & Halaman 404 (`faq.blade.php`, `404.blade.php`)**: Mengubah filter kategori `/faq` menjadi 1 baris geser horizontal di mobile dan menyederhanakan halaman 404 agar ringkas tanpa ikon Pro yang rusak.

## [1.3.3] - 2026-12-11

### Diubah
- **Pengalihan Global Form Admin (`AdminPanelProvider`)**: Menetapkan pengalihan otomatis ke halaman tabel (`index`) setelah membuat atau mengubah data di seluruh resource Filament melalui `resourceCreatePageRedirect('index')` dan `resourceEditPageRedirect('index')`.

### Diperbaiki
- **Ikon & Format Perangkat Notifikasi Telegram (`AuditLogResource`, `AppServiceProvider`, `AuditLogTest`)**: Menambahkan `AuditLogResource::deviceIcon()` agar notifikasi Telegram menampilkan ikon `📱` untuk perangkat seluler (`Android`, `iPhone`, `iPad`) dan `🖥` untuk desktop, serta memperbarui format `parseUserAgent()` menjadi `OS • Browser`.

## [1.3.2] - 2026-12-11

### Diperbaiki
- **Pemetaan Perangkat Notifikasi Login Telegram (`AuditLogResource`, `AppServiceProvider`, `AuditLogTest`)**: Menggunakan `AuditLogResource::parseUserAgent()` pada notifikasi Telegram login berhasil dan gagal agar menampilkan nama browser dan platform secara ringkas (`Browser di Platform`), termasuk deteksi `Opera`, `CriOS`, dan `FxiOS`.

## [1.3.1] - 2026-12-11

### Diperbaiki
- **Responsivitas Footer, Input Pencarian Mobile, dan Perapian Copywriting (`layouts/app.blade.php`, `faq.blade.php`, `cari.blade.php`, `kebijakan_privasi.blade.php`, `ppid.blade.php`, `FaqData`)**: Merapikan tata letak bottom bar footer pada layar mobile dan tablet (`lg:flex-row`), mencegah zoom otomatis pada input pencarian mobile (`text-base sm:text-sm`), mereset item accordion saat mengetik kata kunci, serta menyeragamkan copywriting halaman Kebijakan Privasi, Tanya Jawab, dan PPID agar lebih ringkas dan langsung ke inti.

## [1.3.0] - 2026-12-11

### Ditambahkan
- **Halaman Tanya Jawab, Peta Situs, RSS Feed, dan PPID Pelaksana (`FaqData`, `faq.blade.php`, `peta_situs.blade.php`, `feed.blade.php`, `ppid.blade.php`, `PageController`, `SearchController`, `SitemapController`, `AppServiceProvider`, `layouts/app.blade.php`, `sitemap.blade.php`, `GlobalSearchAndComplianceTest`)**: Menambahkan halaman `/faq` dengan skema `FAQPage` dan integrasi pencarian global `/cari`, halaman `/peta-situs` untuk navigasi pengunjung, endpoint `/feed` berformat RSS 2.0 per tenant, serta halaman `/ppid` untuk klasifikasi informasi publik dan alur permohonan informasi.

### Dihapus
- **Section Sinergi Program Beranda (`home.blade.php`, `GlobalSearchAndComplianceTest`)**: Menghapus section tautan eksternal `Sinergi Program` dari beranda portal kecamatan.

## [1.2.1] - 2026-12-09

### Diperbaiki
- **Penanganan Pesan Error Request Panel Admin (`AdminPanelProvider`)**: Menambahkan notifikasi error khusus per kode status HTTP (`403`, `404`, `413`, `419`, `500`, `503`, serta fallback default) agar pesan kendala saat menyimpan atau memuat data Livewire lebih informatif dan solutif.

## [1.2.0] - 2026-12-08

### Diubah
- **Standarisasi Kategori Potensi Kecamatan (`KecamatanPotential`, `KecamatanPotentialForm`, `potensi.blade.php`, migrasi `merge_umkm_potential_categories_in_kecamatan_potentials_table`)**: Menggabungkan kategori `UMKM` dan `Industri Kreatif` menjadi `UMKM & Ekonomi Kreatif`, menambahkan kategori `Perikanan & Kelautan`, serta menampilkan tab kategori secara dinamis berdasarkan data yang tersedia.
- **Penghapusan Kolom Urutan Form (`ServiceForm`, `IndicatorsRelationManager`, `VillageDirectoryForm`)**: Menghapus kolom `sort_order` dan `order` yang tidak diperlukan pada form layanan, indikator statistik, dan direktori desa.

### Diperbaiki
- **Tautan Lihat Website Multi-Tenant & Aksi Pindah Kelurahan (`AdminPanelProvider`, `OfficialsTable`, `ListOfficials`, `FilamentAccessTest`)**: Menyesuaikan tautan `Lihat Website` pada panel admin agar mengarah ke domain tenant yang sedang aktif, serta merapikan tombol dan modal `Pindahkan ke Kelurahan` maupun `Kelola Pegawai Pindahan`.
- **Placeholder Formulir Admin (`Login`, `PublicFacilityForm`, `EditServiceRequest`, `IndicatorsRelationManager`, `VillageDirectoryForm`)**: Menambahkan contoh placeholder riil pada form login, fasilitas umum, permohonan layanan, indikator statistik, dan direktori desa.

## [1.1.1] - 2026-12-08

### Diperbaiki
- **Skala Tipografi Heading & Subjudul Pencarian (`home.blade.php`, `page-header.blade.php`, `cari.blade.php`)**: Menyeragamkan ukuran heading section beranda ke `text-3xl sm:text-4xl md:text-5xl`, menurunkan header `h1` halaman dalam ke `text-3xl sm:text-4xl lg:text-5xl`, serta meringkas subjudul hero halaman `/cari`.

## [1.1.0] - 2026-12-08

### Ditambahkan
- **Pencarian Global, Sinergi Program, & Estimasi Waktu Layanan (`SearchController`, `cari.blade.php`, `home.blade.php`, `layanan.blade.php`, `Service`, `ServiceForm`, `ServicesTable`, migrasi `add_estimated_time_to_services_table`, `GlobalSearchAndComplianceTest`)**: Menambahkan halaman pencarian global `/cari` beserta tautan di navigasi, section `Sinergi Program` di beranda, kolom `estimated_time` pada layanan, penegasan layanan gratis, serta tabel **Waktu Penyelesaian Layanan** di `/layanan`.

## [1.0.17] - 2026-12-08

### Diperbaiki
- **Subteks Kartu Kelurahan & Penulisan Tellulimpoe (`home.blade.php`, `KecamatanSeeder`)**: Menyamakan subteks kartu metrik Kelurahan di beranda menjadi `Pemerintahan Kelurahan` serta menyeragamkan penulisan `Tellulimpoe` pada seeder kecamatan.

## [1.0.16] - 2026-12-08

### Diperbaiki
- **Jabatan Kepala Wilayah Dinamis & Akses Sync SIMPEG (`home.blade.php`, `ListOfficials`)**: Menampilkan jabatan kepala kecamatan secara dinamis dari `Official->position` (seperti `Plt. Camat` pada Sinjai Selatan) di hero dan sambutan beranda, serta membatasi tombol `Sinkronkan SIMPEG` hanya untuk `super_admin`.

## [1.0.15] - 2026-12-08

### Diperbaiki
- **Penyeragaman Picker Tanggal, Status Tayang, & Pengurutan Berita (`AppServiceProvider`, `DocumentForm`, `ServiceRequestForm`, `ListServiceRequests`, `PostsTable`, `AnnouncementsTable`, `HomeController`, `PostController`, `AnnouncementController`)**: Menyeragamkan seluruh komponen `DatePicker` dan `DateTimePicker` ke picker bawaan browser (`seconds(false)` pada `DateTimePicker`), menambahkan kolom badge status tayang (`Tayang`, `Terjadwal`, `Draft`) pada tabel berita dan pengumuman, serta mengurutkan penayangan publik berdasarkan `published_at`.

## [1.0.14] - 2026-12-08

### Diperbaiki
- **Badge Jabatan & Edge Case Normalisasi SIMPEG (`officials/index.blade.php`, `SimpegService`)**: Memperbaiki badge jabatan panjang agar rapi multi-baris (`rounded-xl`, `leading-snug`, `break-words`), menangani `Hj.` menempel, typo `Masayarakat`, gelar ganda bertitik/spasi tanpa koma, serta menambahkan `M.Adm.KP.` dan `AP.`.

## [1.0.13] - 2026-12-08

### Diperbaiki
- **Normalisasi Nama, Gelar, dan Jabatan SIMPEG (`SimpegService`)**: Mengubah format nama aparatur dari huruf kapital semua menjadi Title Case, menambahkan pemetaan gelar baku `S.Ak.`, `S.AN.`, `S.Kom.I.`, `S.I.Pust.`, dan `S.Tr.P.`, serta menyeragamkan singkatan `Sub Bag` menjadi `Sub Bagian`.

## [1.0.12] - 2026-12-08

### Diperbaiki
- **Responsivitas Modal, Navigasi Mobile, Peta, & Format Tanggal (`potensi.blade.php`, `institutions/index.blade.php`, `layanan.blade.php`, `peta.blade.php`, `layouts/app.blade.php`, `statistics/index.blade.php`, serta pemanggilan `translatedFormat`)**: Memperbaiki responsivitas modal (`max-h-[90dvh]`, `min-h-0`, `break-words`, tombol tutup `w-11 h-11`), menghapus sorotan aktif pada tombol induk menu mobile, memperbarui label `Pimpinan Wilayah` di `peta.blade.php`, menghapus header ganda di luar card grafik `/statistik`, serta menambahkan `->locale('id')` pada seluruh pemformatan tanggal Indonesia.

## [1.0.11] - 2026-12-08

### Ditambahkan
- **Tab Identitas Kecamatan (`ManageSettings`)**: Menampilkan kembali tab `Identitas Kecamatan` dengan kolom `Nama Kecamatan`, `Provinsi`, dan `Kabupaten atau Kota` serta sinkronisasi otomatis `district_name` saat disimpan.

### Diperbaiki
- **Layanan Surat, Fallback Camat, & Dropdown Dokumen (`LetterDocumentService`, `home.blade.php`, `documents/index.blade.php`, `pengaduan.blade.php`, `buku_tamu.blade.php`)**: Memperbaiki fallback penanda tangan `'Lurah'` menjadi `'Camat'` dan strip prefix `'Kecamatan'` pada surat, mengganti fallback `'Lurah'` menjadi `'Camat'` di beranda, menghapus deskripsi empty state statistik wilayah yang mengulang judul, memperbaiki panah dropdown `/dokumen`, serta menyeragamkan placeholder umum.

## [1.0.10] - 2026-12-08

### Ditambahkan
- **Pengelolaan Indikator & Data Tahunan Statistik (`IndicatorsRelationManager`, `StatisticCategoryResource`)**: Menambahkan `IndicatorsRelationManager` untuk mengelola `StatisticIndicator` dan `StatisticData` tahunan langsung pada `Kategori Statistik`.

### Diubah
- **Penataan Grup Menu Admin (`VillageDirectoryResource`, `PublicFacilityResource`, `AdminPanelProvider`)**: Memindahkan `Desa / Kelurahan` dan `Fasilitas Umum` ke grup `Master` serta menghapus grup tunggal `Wilayah` dan `Peta`.
- **Penyederhanaan Form Kategori Statistik (`StatisticCategoryForm`, `StatisticCategoriesTable`)**: Menghapus opsi pemetaan `citizens` dan `families` yang tidak tersedia pada `cms-kecamatan`.

### Diperbaiki
- **Konsistensi Teks, Empty State, & Hero (`home.blade.php`, `layouts/app.blade.php`, `components/page-header.blade.php`, view publik, & form Filament)**: Memperbarui deskripsi footer agar seragam dengan `meta_description`, menyelaraskan styling section `Akses Layanan Cepat` dan grafik `Statistik Wilayah`, menghapus kata `binaan` dan subjudul empty state yang mengulang judul, memperlebar kontainer judul hero (`max-w-5xl`), menyamakan `meta_description` subhalaman dengan subjudul hero, serta memperbaiki sisa label dan placeholder `Kelurahan` menjadi `Kecamatan` (`Aparatur`, `Lembaga`, `Publikasi`, `Fasilitas Umum`, `Buku Tamu`, `Pengumuman`, `Kategori`, `Galeri`, `LetterRegisterExportService`, dan `SEOTest`).

## [1.0.9] - 2026-12-08

### Diubah
- **Meta Description Beranda (`home.blade.php`, `SEOTest`)**: Mengubah `meta_description` beranda menjadi `Portal Informasi dan Layanan Digital Kecamatan ..., Kabupaten ..., Provinsi ....` serta memperbarui cakupan pengujian `SEOTest`.

## [1.0.8] - 2026-12-07

### Diperbaiki
- **Halaman Potensi Kecamatan (`KecamatanPotential`, migrasi `add_deleted_at_to_kecamatan_potentials_table`)**: Menambahkan kolom `deleted_at` yang dibutuhkan oleh `SoftDeletes` pada `kecamatan_potentials` untuk mengatasi error `500` di `/potensi`, serta menambahkan `is_active` ke `$fillable` dan `$casts`.
- **Hero Beranda & Meta Description (`home.blade.php`)**: Menghapus duplikasi nama kecamatan (`Kec. ...`) pada subjudul hero dan `$locationParts`.

## [1.0.7] - 2026-12-07

### Diperbaiki
- **Empty State Indikator Statistik (`statistics/index.blade.php`)**: Menampilkan `x-empty-state` (`Indikator Statistik Belum Tersedia`) ketika kategori statistik belum tersedia alih-alih merender dropdown dan sidebar kategori kosong.
- **Label Resource Wilayah Binaan (`VillageDirectoryResource`)**: Memperbarui label resource admin menjadi `Desa / Kelurahan Binaan`.

## [1.0.6] - 2026-12-07

### Diperbaiki
- **Halaman Statistik Kecamatan (`StatisticService`, `statistics/index.blade.php`)**: Menambahkan key `yoy_growth` pada `StatisticService::buildSummaryCards()` serta pengecekan null aman untuk mengatasi error `500` (`Undefined array key "yoy_growth"`), sekaligus merapikan teks empty state dan prefix berkas ekspor `kecamatan_`.
- **Tampilan Wilayah Binaan di Beranda (`home.blade.php`)**: Menyelaraskan section `#wilayah-binaan` sebagai section mandiri dengan gaya heading, kartu, dan tombol yang konsisten dengan section lain di beranda.
- **Embed Google Maps Kontak (`pages/kontak.blade.php`)**: Menghapus duplikasi nama kecamatan pada query embed Google Maps serta menambahkan atribut `title` pada iframe.
- **Pengaturan, Profil Admin, & Format Nomor Surat (`ManageSettings`, `ManageProfile`, `LetterNumberService`, `VillageDirectoryForm`)**: Menghapus tab `Identitas Kecamatan` yang redundan, menambahkan placeholder `Isi Sambutan Camat`, memperbarui label `Profil Kecamatan`, memperbaiki dukungan token `{kode_kecamatan}` dan `DEFAULT_FORMAT` pada `LetterNumberService`, serta merapikan placeholder `VillageDirectoryForm`.

## [1.0.5] - 2026-12-07

### Diubah
- **Direktori Wilayah Binaan di Beranda (`home.blade.php`, `layouts/app.blade.php`, `pages/profil.blade.php`, `routes/web.php`)**: Memindahkan tampilan daftar desa dan kelurahan binaan langsung ke beranda (`#wilayah-binaan`), menghapus tautan menu `/wilayah` dan bagian duplikat di `/profil`, serta mengarahkan `/wilayah` ke `/#wilayah-binaan`.
- **Penyesuaian Wilayah Nol pada Kecamatan (`home.blade.php`, `pages/profil.blade.php`, `statistics/index.blade.php`, `VillageDirectoryController`)**: Menyembunyikan kartu statistik, item grafik, dan tombol filter untuk jenis wilayah yang berjumlah `0` (seperti kecamatan tanpa desa atau tanpa kelurahan).

## [1.0.4] - 2026-12-07

### Diperbaiki
- **Warna Tema & Pengaturan Warna Primer (`DefaultDataSeeder`, `ManageSettings`)**: Menyetel default `primary_color` ke `#6366f1` (Indigo) pada `DefaultDataSeeder` dan menempatkan opsi Indigo di urutan paling atas pada pengaturan warna primer.
- **Label Wilayah Kecamatan pada Halaman Publik (`home.blade.php`, `resources/views/*`)**: Mengganti sisa label `"Kelurahan"` menjadi `"Kecamatan"` pada beranda, profil, potensi, layanan, berita, pengumuman, galeri, publikasi, dataset, aparatur, lembaga, statistik, buku tamu, kontak, kebijakan privasi, PDF surat, dan halaman `404`.
- **Tampilan Direktori Desa dan Kelurahan Binaan (`villages/index.blade.php`)**: Memperbaiki kelas utilitas tombol dan badge dari `bg-primary`/`text-primary` menjadi `bg-primary-600`/`bg-primary-50`/`text-primary-600` serta menambahkan prefix `Kecamatan` pada subjudul halaman.

## [1.0.3] - 2026-12-07

### Diperbaiki
- **Pengaman Kata Sandi Seeder Production (`DefaultDataSeeder`)**: Mewajibkan `SEED_ADMIN_PASSWORD` pada `.env` saat membuat akun `super_admin` baru di lingkungan `production` agar tidak menggunakan kata sandi acak yang tidak terduga.
- **Pesan Error Gagal Login (`Login`)**: Memperbarui pesan error kegagalan autentikasi menjadi `Username atau kata sandi salah.` karena key translasi `filament-panels::pages/auth/login.messages.failed` tidak tersedia di Filament v4.

## [1.0.2] - 2026-12-07

### Ditambahkan
- **Pemindahan Pegawai ke Kelurahan (`OfficialTransferService`, `OfficialsTable`, `ListOfficials`, `SimpegService`)**: Menambahkan aksi `Pindahkan ke Kelurahan`, `Pindahkan ke Kelurahan Lain`, dan `Kembalikan ke Kecamatan` via API internal terautentikasi serta pengecualian otomatis dari sinkronisasi SIMPEG.
- **Pengaman Klasifikasi Informasi Publik (`DocumentForm`, `documents/index.blade.php`)**: Mengisi otomatis `information_classification` berdasarkan `category`, menetapkan default `setiap_saat`, menampilkan panduan dinamis, dan merapikan label kecamatan pada tampilan arsip dokumen.

### Diperbaiki
- **Tenant Default Login Super Admin (`User`)**: Mengimplementasikan `HasDefaultTenant` agar `super_admin` diarahkan ke tenant sesuai subdomain yang dibuka.
- **Sinkronisasi SIMPEG (`SimpegService`)**: Mengecualikan pangkat dan golongan (`rank`) dari sinkronisasi SIMPEG, memprioritaskan jabatan definitif atas `Plt.`/`Plh.` saat NIP ganda, dan menormalisasi typo jabatan (`Tehnis`, `Pengelolah`, `Kesejahtraan`, `Ketentraman`).

## [1.0.1] - 2026-12-07

### Diubah
- **Katalog 12 Layanan Standar PATEN Kecamatan (`LetterTemplatePresets`, `InitKecamatanCommand`, `ServiceSeeder`)**: Menyelaraskan daftar layanan standar kecamatan ke layanan PATEN (Legalisasi Dokumen, Pengesahan Ahli Waris, Rekomendasi Dispensasi Nikah, Penelitian/KKN, Proposal/Bansos, SKTM, Izin Keramaian, IUMK, Domisili Usaha/Lembaga, Pindah Penduduk, Pertanahan, dan Beda Identitas).

### Diperbaiki
- **Tingkat Jabatan Aparatur Kecamatan (`OfficialForm`, `OfficialsTable`)**: Mengganti label dropdown dan tabel tingkat jabatan dari label kelurahan menjadi `Camat`, `Sekretaris Kecamatan`, `Kepala Seksi atau Kepala Subbagian`, dan `Staf Kecamatan`.
- **Perataan Bagan SOTK (`officials/index.blade.php`)**: Mengubah `.sotk-zoom-wrapper` ke `display: flex`, `.sotk-zoom-content` ke `margin: auto` dengan `transform-origin: top center`, serta memusatkan posisi gulir horizontal saat modal bagan struktur organisasi dibuka.

## [1.0.0] - 2026-12-07

### Ditambahkan
- **Arsitektur Multi-Tenant 9 Kecamatan**: Tabel `kecamatans`, `KecamatanSeeder` untuk 9 kecamatan Kabupaten Sinjai (`sinjai-utara`, `sinjai-timur`, `sinjai-tengah`, `sinjai-barat`, `sinjai-selatan`, `sinjai-borong`, `tellulimpoe`, `bulupoddo`, `pulausembilan`), middleware `ResolveKecamatan`, `TenantContext`, trait `BelongsToKecamatan`, dan integrasi Filament Tenancy untuk `super_admin` serta `admin_kecamatan`.
- **Direktori Desa dan Kelurahan Binaan**: Modul `VillageDirectory` beserta resource Filament (`VillageDirectoryResource`), seeder 80 desa dan kelurahan binaan Kabupaten Sinjai (`VillageDirectorySeeder`), serta halaman publik `/wilayah` dengan filter jenis wilayah dan tautan portal resmi masing-masing desa atau kelurahan.
- **Potensi dan Dokumen Kecamatan**: Model `KecamatanPotential`, resource Filament `KecamatanPotentialResource`, serta kategori dokumen kecamatan pada `Document` (`Keputusan Camat`, `Surat Edaran Camat`, `Standar Pelayanan`, `Dokumen Perencanaan`, `Laporan Penyelenggaraan`).
- **Sinkronisasi SIMPEG Kantor Kecamatan**: `SimpegService::filterForKecamatan()` yang menyaring pegawai per `simpeg_unit_id` kecamatan dengan mengecualikan pegawai kelurahan serta memetakan hierarki `Camat` dan `Sekretaris Kecamatan`, beserta perintah `php artisan simpeg:sync`.
- **Inisialisasi Tenant**: Perintah `php artisan kecamatan:init` untuk menyiapkan pengaturan awal, kategori berita, dan 16 layanan PATEN standar per kecamatan.
- **Tema Default Indigo**: Pengaturan tema warna utama bawaan `#6366f1` (`Indigo`) pada panel admin Filament dan frontend Tailwind CSS v4 dengan opsi pemilih tema pada `ManageSettings`.

### Diubah
- **Layanan PATEN dan TTE BSrE**: Pengajuan layanan `/layanan`, penerbitan draf PDF, penomoran surat otomatis, dan verifikasi tanda tangan elektronik `/verifikasi/{token}` kini menerima input identitas pemohon secara langsung tanpa ketergantungan tabel kependudukan mikro.
- **Statistik dan Dataset Terbuka**: Halaman `/statistik` dan `/dataset` kini berfokus pada indikator statistik kecamatan (`StatisticCategory`, `StatisticIndicator`, `StatisticData`) serta ekspor CSV dan XLSX direktori desa dan kelurahan binaan.

### Dihapus
- Menghapus seluruh modul, model, migrasi, kebijakan, dan tampilan kependudukan mikro (`Citizen`, `Family`, `Lingkungan`) yang tidak digunakan pada level kecamatan.
