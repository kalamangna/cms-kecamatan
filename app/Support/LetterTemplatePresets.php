<?php

namespace App\Support;

class LetterTemplatePresets
{
    /**
     * Katalog 12 layanan standar PATEN kecamatan beserta template surat dan berkas persyaratan.
     *
     * @return array<string, array{
     *     label: string,
     *     title: string,
     *     category: string,
     *     sort_order: int,
     *     description: string,
     *     requirements: string,
     *     letter_code: string,
     *     letter_title: string,
     *     letter_template: string,
     *     form_fields: array<int, array{label: string, key: string, type: string, placeholder: string, is_required: bool}>,
     *     requirement_items: array<int, array{name: string, description: string, is_required: bool}>,
     *     aliases: array<int, string>
     * }>
     */
    public static function standardCatalog(): array
    {
        return [
            'legalisasi' => [
                'label' => 'Legalisasi Dokumen',
                'title' => 'Legalisasi Dokumen',
                'category' => 'Perizinan dan Umum',
                'sort_order' => 1,
                'description' => 'Pengesahan fotokopi dokumen kependudukan, pendidikan, atau surat keterangan resmi sesuai dokumen asli oleh pejabat kecamatan.',
                'requirements' => '<ol><li>Dokumen asli yang akan dilegalisasi</li><li>Fotokopi dokumen yang terbaca jelas</li><li>KTP pemohon</li></ol>',
                'letter_code' => '400.12.2',
                'letter_title' => 'SURAT KETERANGAN LEGALISASI DOKUMEN',
                'letter_template' => '<p>Yang bertanda tangan di bawah ini {{signer_position}} {{village_name}}, Kabupaten {{regency_name}}, menerangkan bahwa:</p>
<table>
    <tr><td style="width: 170px;">Nama Pemohon</td><td style="width: 14px;">:</td><td><strong>{{applicant_name}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{applicant_nik}}</td></tr>
    <tr><td>Alamat</td><td>:</td><td>{{full_address}}</td></tr>
    <tr><td>Jenis Dokumen</td><td>:</td><td>{{jenis_dokumen}}</td></tr>
    <tr><td>Nomor Dokumen</td><td>:</td><td>{{nomor_dokumen}}</td></tr>
</table>
<p>Salinan dokumen tersebut telah dicocokkan dengan dokumen aslinya dan disahkan untuk keperluan: <strong>{{keperluan}}</strong>.</p>
<p>Demikian keterangan pengesahan ini dibuat untuk dipergunakan sebagaimana mestinya.</p>',
                'form_fields' => [
                    ['label' => 'Jenis Dokumen', 'key' => 'jenis_dokumen', 'type' => 'text', 'placeholder' => 'Kartu Keluarga, Ijazah, atau SKCK', 'is_required' => true],
                    ['label' => 'Nomor Dokumen', 'key' => 'nomor_dokumen', 'type' => 'text', 'placeholder' => 'Nomor dokumen yang dilegalisasi', 'is_required' => true],
                    ['label' => 'Keperluan Legalisasi', 'key' => 'keperluan', 'type' => 'textarea', 'placeholder' => 'Pendaftaran CPNS, perbankan, atau administrasi sekolah', 'is_required' => true],
                ],
                'requirement_items' => [
                    ['name' => 'Foto KTP Pemohon', 'description' => 'Foto KTP asli yang terbaca jelas', 'is_required' => true],
                    ['name' => 'Salinan Dokumen yang Dilegalisasi', 'description' => 'Pindai dokumen asli atau salinan yang akan disahkan', 'is_required' => true],
                ],
                'aliases' => ['Legalisir Dokumen', 'Legalisasi Surat'],
            ],
            'ahli_waris' => [
                'label' => 'Pengesahan Surat Keterangan Ahli Waris',
                'title' => 'Pengesahan Surat Keterangan Ahli Waris',
                'category' => 'Pemerintahan',
                'sort_order' => 2,
                'description' => 'Penandasahan dan register surat keterangan ahli waris yang telah diketahui oleh Kepala Desa atau Lurah setempat.',
                'requirements' => '<ol><li>Surat Keterangan Ahli Waris dari desa atau kelurahan</li><li>KTP seluruh ahli waris</li><li>Kartu Keluarga dan akta kematian pewaris</li></ol>',
                'letter_code' => '400.12.2',
                'letter_title' => 'SURAT PENGESAHAN KETERANGAN AHLI WARIS',
                'letter_template' => '<p>Yang bertanda tangan di bawah ini {{signer_position}} {{village_name}}, Kabupaten {{regency_name}}, setelah meneliti berkas pengantar dari desa atau kelurahan, dengan ini mengesahkan keterangan ahli waris dari almarhum atau almarhumah:</p>
<table>
    <tr><td style="width: 170px;">Nama Pewaris</td><td style="width: 14px;">:</td><td><strong>{{nama_pewaris}}</strong></td></tr>
    <tr><td>Tanggal Meninggal</td><td>:</td><td>{{tanggal_meninggal}}</td></tr>
    <tr><td>Nama Pemohon</td><td style="width: 14px;">:</td><td>{{applicant_name}}</td></tr>
    <tr><td>NIK Pemohon</td><td>:</td><td>{{applicant_nik}}</td></tr>
    <tr><td>Daftar Ahli Waris</td><td>:</td><td>{{daftar_ahli_waris}}</td></tr>
</table>
<p>Pengesahan ini diterbitkan untuk keperluan: <strong>{{keperluan}}</strong>.</p>
<p>Demikian surat pengesahan ini dibuat untuk dipergunakan sebagaimana mestinya.</p>',
                'form_fields' => [
                    ['label' => 'Nama Pewaris', 'key' => 'nama_pewaris', 'type' => 'text', 'placeholder' => 'Nama lengkap almarhum atau almarhumah', 'is_required' => true],
                    ['label' => 'Tanggal Meninggal Pewaris', 'key' => 'tanggal_meninggal', 'type' => 'date', 'placeholder' => '', 'is_required' => true],
                    ['label' => 'Daftar Ahli Waris', 'key' => 'daftar_ahli_waris', 'type' => 'textarea', 'placeholder' => 'Sebutkan nama ahli waris dan hubungan keluarga', 'is_required' => true],
                    ['label' => 'Keperluan Surat', 'key' => 'keperluan', 'type' => 'textarea', 'placeholder' => 'Pengurusan hak waris perbankan atau sertifikat tanah', 'is_required' => true],
                ],
                'requirement_items' => [
                    ['name' => 'Surat Keterangan Ahli Waris Desa atau Kelurahan', 'description' => 'Dokumen ahli waris yang sudah ditandatangani Kepala Desa atau Lurah', 'is_required' => true],
                    ['name' => 'Foto KTP Pemohon', 'description' => 'Foto KTP ahli waris yang mengajukan', 'is_required' => true],
                    ['name' => 'Foto Akta Kematian Pewaris', 'description' => 'Akta kematian atau surat keterangan kematian pewaris', 'is_required' => true],
                ],
                'aliases' => ['Surat Keterangan Ahli Waris', 'Keterangan Ahli Waris'],
            ],
            'dispensasi_nikah' => [
                'label' => 'Rekomendasi Dispensasi Nikah',
                'title' => 'Rekomendasi Dispensasi Nikah',
                'category' => 'Pemerintahan',
                'sort_order' => 3,
                'description' => 'Surat rekomendasi camat sebagai pengantar dispensasi waktu pernikahan atau permohonan dispensasi kawin ke Pengadilan Agama dan KUA.',
                'requirements' => '<ol><li>Surat pengantar nikah dari desa atau kelurahan</li><li>KTP dan Kartu Keluarga calon pengantin</li><li>Surat penolakan atau keterangan dari KUA jika diperlukan</li></ol>',
                'letter_code' => '400.12.3',
                'letter_title' => 'SURAT REKOMENDASI DISPENSASI NIKAH',
                'letter_template' => '<p>Yang bertanda tangan di bawah ini {{signer_position}} {{village_name}}, Kabupaten {{regency_name}}, memberikan rekomendasi dispensasi nikah kepada:</p>
<table>
    <tr><td style="width: 170px;">Nama Pemohon</td><td style="width: 14px;">:</td><td><strong>{{applicant_name}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{applicant_nik}}</td></tr>
    <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>{{birth_place_date}}</td></tr>
    <tr><td>Alamat</td><td>:</td><td>{{full_address}}</td></tr>
    <tr><td>Nama Calon Pasangan</td><td>:</td><td>{{nama_pasangan}}</td></tr>
    <tr><td>Rencana Tanggal Akad</td><td>:</td><td>{{tanggal_akad}}</td></tr>
</table>
<p>Rekomendasi ini diberikan sebagai kelengkapan administrasi pengurusan pernikahan pada <strong>{{tujuan_kua}}</strong> dengan alasan: {{alasan_dispensasi}}.</p>
<p>Demikian surat rekomendasi ini dibuat untuk dipergunakan sebagaimana mestinya.</p>',
                'form_fields' => [
                    ['label' => 'Nama Calon Pasangan', 'key' => 'nama_pasangan', 'type' => 'text', 'placeholder' => 'Nama lengkap calon mempelai', 'is_required' => true],
                    ['label' => 'Rencana Tanggal Akad', 'key' => 'tanggal_akad', 'type' => 'date', 'placeholder' => '', 'is_required' => true],
                    ['label' => 'KUA atau Pengadilan Tujuan', 'key' => 'tujuan_kua', 'type' => 'text', 'placeholder' => 'KUA Kecamatan Sinjai Tengah', 'is_required' => true],
                    ['label' => 'Alasan Dispensasi', 'key' => 'alasan_dispensasi', 'type' => 'textarea', 'placeholder' => 'Dispensasi waktu kurang dari 10 hari kerja atau batas usia', 'is_required' => true],
                ],
                'requirement_items' => [
                    ['name' => 'Surat Pengantar Desa atau Kelurahan', 'description' => 'Pengantar administrasi nikah dari desa atau kelurahan', 'is_required' => true],
                    ['name' => 'Foto KTP Pemohon', 'description' => 'Foto KTP asli calon pengantin atau wali', 'is_required' => true],
                    ['name' => 'Foto Kartu Keluarga', 'description' => 'Foto Kartu Keluarga pemohon', 'is_required' => true],
                ],
                'aliases' => ['Dispensasi Nikah', 'Surat Pengantar Nikah', 'Pengantar Nikah'],
            ],
            'rekomendasi_penelitian' => [
                'label' => 'Rekomendasi Penelitian atau KKN',
                'title' => 'Rekomendasi Penelitian atau KKN',
                'category' => 'Perizinan dan Umum',
                'sort_order' => 4,
                'description' => 'Surat rekomendasi izin pelaksanaan penelitian, survei lapangan, PKL, atau Kuliah Kerja Nyata di wilayah kecamatan.',
                'requirements' => '<ol><li>Surat pengantar dari perguruan tinggi atau instansi</li><li>Surat rekomendasi Kesbangpol Kabupaten Sinjai jika lintas daerah</li><li>KTP atau Kartu Mahasiswa pemohon</li></ol>',
                'letter_code' => '000.9',
                'letter_title' => 'SURAT REKOMENDASI PENELITIAN',
                'letter_template' => '<p>Yang bertanda tangan di bawah ini {{signer_position}} {{village_name}}, Kabupaten {{regency_name}}, memberikan rekomendasi pelaksanaan kegiatan penelitian atau pengabdian kepada:</p>
<table>
    <tr><td style="width: 170px;">Nama Pemohon</td><td style="width: 14px;">:</td><td><strong>{{applicant_name}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{applicant_nik}}</td></tr>
    <tr><td>Asal Instansi atau Kampus</td><td style="width: 14px;">:</td><td>{{asal_instansi}}</td></tr>
    <tr><td>Judul atau Topik Kegiatan</td><td>:</td><td>{{judul_kegiatan}}</td></tr>
    <tr><td>Lokasi Sasaran</td><td>:</td><td>{{lokasi_kegiatan}}</td></tr>
    <tr><td>Waktu Pelaksanaan</td><td>:</td><td>{{waktu_pelaksanaan}}</td></tr>
</table>
<p>Kepada pemerintah desa, kelurahan, dan instansi terkait di wilayah Kecamatan {{village_name}} agar dapat memberikan fasilitasi seperlunya sesuai ketentuan yang berlaku.</p>
<p>Demikian surat rekomendasi ini dibuat untuk dipergunakan sebagaimana mestinya.</p>',
                'form_fields' => [
                    ['label' => 'Asal Instansi atau Perguruan Tinggi', 'key' => 'asal_instansi', 'type' => 'text', 'placeholder' => 'Universitas Hasanuddin', 'is_required' => true],
                    ['label' => 'Judul atau Topik Kegiatan', 'key' => 'judul_kegiatan', 'type' => 'textarea', 'placeholder' => 'Penelitian skripsi atau KKN Tematik', 'is_required' => true],
                    ['label' => 'Lokasi Desa atau Kelurahan Sasaran', 'key' => 'lokasi_kegiatan', 'type' => 'text', 'placeholder' => 'Seluruh desa dan kelurahan di kecamatan', 'is_required' => true],
                    ['label' => 'Waktu Pelaksanaan', 'key' => 'waktu_pelaksanaan', 'type' => 'text', 'placeholder' => '10 Desember 2026 sampai 10 Januari 2027', 'is_required' => true],
                ],
                'requirement_items' => [
                    ['name' => 'Surat Pengantar Kampus atau Instansi', 'description' => 'Surat tugas atau permohonan izin penelitian resmi', 'is_required' => true],
                    ['name' => 'Foto KTP atau KTM', 'description' => 'Identitas resmi peneliti atau koordinator kegiatan', 'is_required' => true],
                ],
                'aliases' => ['Izin Penelitian', 'Rekomendasi Riset', 'Rekomendasi KKN'],
            ],
            'rekomendasi_bansos' => [
                'label' => 'Rekomendasi Proposal atau Bantuan Sosial',
                'title' => 'Rekomendasi Proposal atau Bantuan Sosial',
                'category' => 'Kesejahteraan Sosial',
                'sort_order' => 5,
                'description' => 'Rekomendasi camat atas pengajuan proposal bantuan sosial, kelompok usaha, rumah ibadah, atau kegiatan lembaga kemasyarakatan.',
                'requirements' => '<ol><li>Proposal permohonan bantuan yang telah diketahui Kepala Desa atau Lurah</li><li>Fotokopi KTP ketua atau penanggung jawab</li><li>SK kepengurusan kelompok atau lembaga</li></ol>',
                'letter_code' => '400.9',
                'letter_title' => 'SURAT REKOMENDASI PROPOSAL BANTUAN',
                'letter_template' => '<p>Yang bertanda tangan di bawah ini {{signer_position}} {{village_name}}, Kabupaten {{regency_name}}, memberikan rekomendasi permohonan bantuan kepada:</p>
<table>
    <tr><td style="width: 170px;">Nama Pemohon atau Ketua</td><td style="width: 14px;">:</td><td><strong>{{applicant_name}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{applicant_nik}}</td></tr>
    <tr><td>Nama Kelompok atau Lembaga</td><td>:</td><td>{{nama_lembaga}}</td></tr>
    <tr><td>Alamat Sekretariat</td><td>:</td><td>{{full_address}}</td></tr>
    <tr><td>Instansi Tujuan Proposal</td><td>:</td><td>{{instansi_tujuan}}</td></tr>
</table>
<p>Rekomendasi ini diberikan untuk mendukung pengajuan proposal: <strong>{{judul_proposal}}</strong>.</p>
<p>Demikian surat rekomendasi ini dibuat untuk dipergunakan sebagaimana mestinya.</p>',
                'form_fields' => [
                    ['label' => 'Nama Kelompok atau Lembaga', 'key' => 'nama_lembaga', 'type' => 'text', 'placeholder' => 'Kelompok Tani Harapan Jaya', 'is_required' => true],
                    ['label' => 'Judul Proposal Bantuan', 'key' => 'judul_proposal', 'type' => 'textarea', 'placeholder' => 'Pengadaan sarana pertanian atau rehabilitasi masjid', 'is_required' => true],
                    ['label' => 'Instansi Tujuan Proposal', 'key' => 'instansi_tujuan', 'type' => 'text', 'placeholder' => 'Bupati Sinjai atau Dinas terkait', 'is_required' => true],
                ],
                'requirement_items' => [
                    ['name' => 'Dokumen Proposal Diketahui Desa atau Kelurahan', 'description' => 'Salinan proposal lengkap dengan pengesahan Kepala Desa atau Lurah', 'is_required' => true],
                    ['name' => 'Foto KTP Penanggung Jawab', 'description' => 'Foto KTP ketua atau penanggung jawab lembaga', 'is_required' => true],
                ],
                'aliases' => ['Rekomendasi Proposal', 'Rekomendasi Bantuan'],
            ],
            'tidak_mampu' => [
                'label' => 'Rekomendasi Keterangan Tidak Mampu',
                'title' => 'Rekomendasi Keterangan Tidak Mampu',
                'category' => 'Kesejahteraan Sosial',
                'sort_order' => 6,
                'description' => 'Pengesahan atau rekomendasi Surat Keterangan Tidak Mampu untuk pengurusan beasiswa, keringanan biaya pendidikan, dan layanan kesehatan.',
                'requirements' => '<ol><li>Surat Keterangan Tidak Mampu dari desa atau kelurahan</li><li>KTP asli pemohon</li><li>Kartu Keluarga</li></ol>',
                'letter_code' => '400.9',
                'letter_title' => 'SURAT REKOMENDASI KETERANGAN TIDAK MAMPU',
                'letter_template' => '<p>Yang bertanda tangan di bawah ini {{signer_position}} {{village_name}}, Kabupaten {{regency_name}}, berdasarkan surat pengantar dari desa atau kelurahan menerangkan bahwa:</p>
<table>
    <tr><td style="width: 170px;">Nama Lengkap</td><td style="width: 14px;">:</td><td><strong>{{applicant_name}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{applicant_nik}}</td></tr>
    <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>{{birth_place_date}}</td></tr>
    <tr><td>Jenis Kelamin</td><td>:</td><td>{{gender}}</td></tr>
    <tr><td>Pekerjaan</td><td>:</td><td>{{job}}</td></tr>
    <tr><td>Alamat</td><td>:</td><td>{{full_address}}</td></tr>
</table>
<p>Orang tersebut di atas benar warga Kecamatan {{village_name}} yang tergolong keluarga kurang mampu secara ekonomi.</p>
<p>Rekomendasi ini diterbitkan untuk keperluan: <strong>{{keperluan}}</strong>.</p>
<p>Demikian surat rekomendasi ini dibuat untuk dipergunakan sebagaimana mestinya.</p>',
                'form_fields' => [
                    ['label' => 'Keperluan Surat', 'key' => 'keperluan', 'type' => 'textarea', 'placeholder' => 'Pengajuan beasiswa KIP Kuliah atau jaminan kesehatan', 'is_required' => true],
                ],
                'requirement_items' => [
                    ['name' => 'SKTM dari Desa atau Kelurahan', 'description' => 'Surat keterangan tidak mampu yang ditandatangani Kepala Desa atau Lurah', 'is_required' => true],
                    ['name' => 'Foto KTP Pemohon', 'description' => 'Foto KTP asli yang terbaca jelas', 'is_required' => true],
                    ['name' => 'Foto Kartu Keluarga', 'description' => 'Foto Kartu Keluarga yang masih berlaku', 'is_required' => true],
                ],
                'aliases' => ['Surat Keterangan Tidak Mampu', 'Surat Keterangan Kurang Mampu', 'SKTM'],
            ],
            'izin_keramaian' => [
                'label' => 'Rekomendasi Izin Keramaian',
                'title' => 'Rekomendasi Izin Keramaian',
                'category' => 'Ketenteraman dan Ketertiban',
                'sort_order' => 7,
                'description' => 'Rekomendasi camat untuk penyelenggaraan kegiatan masyarakat, turnamen olahraga, atau hiburan sebelum pengurusan izin kepolisian.',
                'requirements' => '<ol><li>Surat pengantar dari desa atau kelurahan</li><li>KTP penanggung jawab kegiatan</li><li>Rincian jadwal dan lokasi kegiatan</li></ol>',
                'letter_code' => '300.1',
                'letter_title' => 'SURAT REKOMENDASI IZIN KERAMAIAN',
                'letter_template' => '<p>Yang bertanda tangan di bawah ini {{signer_position}} {{village_name}}, Kabupaten {{regency_name}}, memberikan rekomendasi izin keramaian kepada penanggung jawab kegiatan:</p>
<table>
    <tr><td style="width: 170px;">Nama Penanggung Jawab</td><td style="width: 14px;">:</td><td><strong>{{applicant_name}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{applicant_nik}}</td></tr>
    <tr><td>Alamat</td><td>:</td><td>{{full_address}}</td></tr>
    <tr><td>Nama Kegiatan</td><td>:</td><td>{{nama_acara}}</td></tr>
    <tr><td>Tanggal Pelaksanaan</td><td>:</td><td>{{tanggal_acara}}</td></tr>
    <tr><td>Lokasi Kegiatan</td><td>:</td><td>{{lokasi_acara}}</td></tr>
</table>
<p>Penanggung jawab kegiatan wajib menjaga ketertiban umum dan berkoordinasi dengan unsur keamanan setempat.</p>
<p>Demikian surat rekomendasi ini dibuat untuk dipergunakan sebagaimana mestinya.</p>',
                'form_fields' => [
                    ['label' => 'Nama Kegiatan', 'key' => 'nama_acara', 'type' => 'text', 'placeholder' => 'Turnamen olahraga atau resepsi masyarakat', 'is_required' => true],
                    ['label' => 'Tanggal Pelaksanaan', 'key' => 'tanggal_acara', 'type' => 'date', 'placeholder' => '', 'is_required' => true],
                    ['label' => 'Lokasi Kegiatan', 'key' => 'lokasi_acara', 'type' => 'textarea', 'placeholder' => 'Lapangan kecamatan atau gedung serbaguna', 'is_required' => true],
                ],
                'requirement_items' => [
                    ['name' => 'Surat Pengantar Desa atau Kelurahan', 'description' => 'Pengantar izin kegiatan dari desa atau kelurahan', 'is_required' => true],
                    ['name' => 'Foto KTP Penanggung Jawab', 'description' => 'Foto KTP asli penanggung jawab acara', 'is_required' => true],
                ],
                'aliases' => ['Surat Pengantar Izin Keramaian', 'Surat Izin Keramaian'],
            ],
            'usaha' => [
                'label' => 'Rekomendasi Izin Usaha Mikro dan Kecil',
                'title' => 'Rekomendasi Izin Usaha Mikro dan Kecil',
                'category' => 'Ekonomi dan Usaha',
                'sort_order' => 8,
                'description' => 'Surat rekomendasi camat bagi pelaku usaha mikro dan kecil untuk keperluan pembiayaan perbankan atau pendampingan NIB.',
                'requirements' => '<ol><li>Surat keterangan usaha dari desa atau kelurahan</li><li>KTP pemilik usaha</li><li>Foto lokasi tempat usaha</li></ol>',
                'letter_code' => '500.3',
                'letter_title' => 'SURAT REKOMENDASI USAHA MIKRO DAN KECIL',
                'letter_template' => '<p>Yang bertanda tangan di bawah ini {{signer_position}} {{village_name}}, Kabupaten {{regency_name}}, berdasarkan keterangan pemerintah desa atau kelurahan menerangkan bahwa:</p>
<table>
    <tr><td style="width: 170px;">Nama Pemilik Usaha</td><td style="width: 14px;">:</td><td><strong>{{applicant_name}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{applicant_nik}}</td></tr>
    <tr><td>Alamat Pemilik</td><td>:</td><td>{{full_address}}</td></tr>
    <tr><td>Nama Usaha</td><td>:</td><td><strong>{{nama_usaha}}</strong></td></tr>
    <tr><td>Bidang Usaha</td><td>:</td><td>{{jenis_usaha}}</td></tr>
    <tr><td>Alamat Usaha</td><td>:</td><td>{{alamat_usaha}}</td></tr>
</table>
<p>Usaha tersebut benar beroperasi di wilayah Kecamatan {{village_name}} dan direkomendasikan untuk keperluan: <strong>{{keperluan}}</strong>.</p>
<p>Demikian surat rekomendasi ini dibuat untuk dipergunakan sebagaimana mestinya.</p>',
                'form_fields' => [
                    ['label' => 'Nama Usaha', 'key' => 'nama_usaha', 'type' => 'text', 'placeholder' => 'UD Sumber Rejeki', 'is_required' => true],
                    ['label' => 'Bidang Usaha', 'key' => 'jenis_usaha', 'type' => 'text', 'placeholder' => 'Perdagangan sembako atau kuliner', 'is_required' => true],
                    ['label' => 'Alamat Usaha', 'key' => 'alamat_usaha', 'type' => 'textarea', 'placeholder' => 'Jalan poros kecamatan atau pasar sentral', 'is_required' => true],
                    ['label' => 'Keperluan Surat', 'key' => 'keperluan', 'type' => 'textarea', 'placeholder' => 'Pengajuan KUR perbankan atau pendaftaran NIB', 'is_required' => true],
                ],
                'requirement_items' => [
                    ['name' => 'Surat Keterangan Usaha Desa atau Kelurahan', 'description' => 'SKU dari desa atau kelurahan setempat', 'is_required' => true],
                    ['name' => 'Foto KTP Pemilik Usaha', 'description' => 'Foto KTP asli yang terbaca jelas', 'is_required' => true],
                    ['name' => 'Foto Tempat Usaha', 'description' => 'Foto tampak depan lokasi usaha', 'is_required' => false],
                ],
                'aliases' => ['Surat Keterangan Usaha', 'Keterangan Usaha', 'IUMK'],
            ],
            'domisili' => [
                'label' => 'Rekomendasi Domisili Usaha atau Lembaga',
                'title' => 'Rekomendasi Domisili Usaha atau Lembaga',
                'category' => 'Ekonomi dan Usaha',
                'sort_order' => 9,
                'description' => 'Surat keterangan atau rekomendasi domisili usaha, yayasan, koperasi, atau lembaga di wilayah kecamatan.',
                'requirements' => '<ol><li>Surat keterangan domisili dari desa atau kelurahan</li><li>KTP penanggung jawab</li><li>Akta pendirian atau profil lembaga</li></ol>',
                'letter_code' => '500.3',
                'letter_title' => 'SURAT REKOMENDASI DOMISILI USAHA ATAU LEMBAGA',
                'letter_template' => '<p>Yang bertanda tangan di bawah ini {{signer_position}} {{village_name}}, Kabupaten {{regency_name}}, menerangkan bahwa:</p>
<table>
    <tr><td style="width: 170px;">Nama Lembaga atau Usaha</td><td style="width: 14px;">:</td><td><strong>{{nama_lembaga}}</strong></td></tr>
    <tr><td>Penanggung Jawab</td><td>:</td><td>{{applicant_name}}</td></tr>
    <tr><td>NIK Penanggung Jawab</td><td>:</td><td>{{applicant_nik}}</td></tr>
    <tr><td>Alamat Domisili</td><td>:</td><td>{{alamat_lembaga}}</td></tr>
</table>
<p>Usaha atau lembaga tersebut di atas benar berdomisili dan menjalankan kegiatan di wilayah Kecamatan {{village_name}}, Kabupaten {{regency_name}}.</p>
<p>Surat ini diterbitkan untuk keperluan: <strong>{{keperluan}}</strong>.</p>
<p>Demikian surat rekomendasi ini dibuat untuk dipergunakan sebagaimana mestinya.</p>',
                'form_fields' => [
                    ['label' => 'Nama Usaha atau Lembaga', 'key' => 'nama_lembaga', 'type' => 'text', 'placeholder' => 'Yayasan Pendidikan atau CV Maju Bersama', 'is_required' => true],
                    ['label' => 'Alamat Usaha atau Lembaga', 'key' => 'alamat_lembaga', 'type' => 'textarea', 'placeholder' => 'Alamat lengkap lokasi usaha atau lembaga', 'is_required' => true],
                    ['label' => 'Keperluan Surat', 'key' => 'keperluan', 'type' => 'textarea', 'placeholder' => 'Pembukaan rekening lembaga atau perizinan operasional', 'is_required' => true],
                ],
                'requirement_items' => [
                    ['name' => 'Surat Keterangan Domisili Desa atau Kelurahan', 'description' => 'Pengantar domisili usaha atau lembaga dari desa atau kelurahan', 'is_required' => true],
                    ['name' => 'Foto KTP Penanggung Jawab', 'description' => 'Foto KTP asli pimpinan atau penanggung jawab', 'is_required' => true],
                ],
                'aliases' => ['Surat Keterangan Domisili', 'Keterangan Domisili', 'Surat Keterangan Domisili Usaha atau Lembaga'],
            ],
            'pindah' => [
                'label' => 'Rekomendasi Pindah Penduduk Antar Wilayah',
                'title' => 'Rekomendasi Pindah Penduduk Antar Wilayah',
                'category' => 'Pemerintahan',
                'sort_order' => 10,
                'description' => 'Pengesahan atau pengantar perpindahan domisili warga lintas kecamatan atau kabupaten menuju Dinas Dukcapil.',
                'requirements' => '<ol><li>Surat pengantar pindah dari desa atau kelurahan</li><li>KTP asli pemohon</li><li>Kartu Keluarga asli</li></ol>',
                'letter_code' => '400.12.2',
                'letter_title' => 'SURAT REKOMENDASI PINDAH PENDUDUK',
                'letter_template' => '<p>Yang bertanda tangan di bawah ini {{signer_position}} {{village_name}}, Kabupaten {{regency_name}}, memberikan rekomendasi pengurusan pindah penduduk kepada:</p>
<table>
    <tr><td style="width: 170px;">Nama Lengkap</td><td style="width: 14px;">:</td><td><strong>{{applicant_name}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{applicant_nik}}</td></tr>
    <tr><td>Alamat Asal</td><td>:</td><td>{{full_address}}</td></tr>
    <tr><td>Alamat Tujuan Pindah</td><td>:</td><td>{{alamat_tujuan}}</td></tr>
    <tr><td>Jumlah Pengikut</td><td>:</td><td>{{jumlah_pengikut}}</td></tr>
</table>
<p>Surat rekomendasi ini diterbitkan sebagai pengantar pengurusan Surat Keterangan Pindah WNI di Dinas Kependudukan dan Pencatatan Sipil.</p>
<p>Demikian surat rekomendasi ini dibuat untuk dipergunakan sebagaimana mestinya.</p>',
                'form_fields' => [
                    ['label' => 'Alamat Tujuan Pindah', 'key' => 'alamat_tujuan', 'type' => 'textarea', 'placeholder' => 'Jalan, Desa atau Kelurahan, Kecamatan, Kabupaten tujuan', 'is_required' => true],
                    ['label' => 'Jumlah Pengikut', 'key' => 'jumlah_pengikut', 'type' => 'text', 'placeholder' => 'Tidak ada atau 2 orang anggota keluarga', 'is_required' => true],
                ],
                'requirement_items' => [
                    ['name' => 'Surat Pengantar Pindah Desa atau Kelurahan', 'description' => 'Pengantar pindah dari desa atau kelurahan asal', 'is_required' => true],
                    ['name' => 'Foto KTP Pemohon', 'description' => 'Foto KTP asli pemohon', 'is_required' => true],
                    ['name' => 'Foto Kartu Keluarga', 'description' => 'Foto Kartu Keluarga asli', 'is_required' => true],
                ],
                'aliases' => ['Surat Keterangan Pindah Penduduk', 'Pengantar Perubahan KK'],
            ],
            'pertanahan' => [
                'label' => 'Rekomendasi Administrasi Pertanahan',
                'title' => 'Rekomendasi Administrasi Pertanahan',
                'category' => 'Pemerintahan',
                'sort_order' => 11,
                'description' => 'Register atau rekomendasi administrasi penguasaan tanah, sporadik, atau kelengkapan berkas PPAT Sementara di kecamatan.',
                'requirements' => '<ol><li>Surat keterangan tanah atau sporadik dari desa atau kelurahan</li><li>Fotokopi KTP pemohon dan saksi batas</li><li>Bukti pembayaran PBB tahun berjalan</li></ol>',
                'letter_code' => '500.17',
                'letter_title' => 'SURAT REKOMENDASI ADMINISTRASI PERTANAHAN',
                'letter_template' => '<p>Yang bertanda tangan di bawah ini {{signer_position}} {{village_name}}, Kabupaten {{regency_name}}, berdasarkan berkas keterangan dari pemerintah desa atau kelurahan menerangkan bahwa:</p>
<table>
    <tr><td style="width: 170px;">Nama Pemohon</td><td style="width: 14px;">:</td><td><strong>{{applicant_name}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{applicant_nik}}</td></tr>
    <tr><td>Alamat Pemohon</td><td>:</td><td>{{full_address}}</td></tr>
    <tr><td>Lokasi Bidang Tanah</td><td>:</td><td>{{lokasi_tanah}}</td></tr>
    <tr><td>Luas Tanah Perkiraan</td><td>:</td><td>{{luas_tanah}}</td></tr>
</table>
<p>Berkas administrasi bidang tanah tersebut telah diregister di Kantor Kecamatan {{village_name}} untuk keperluan: <strong>{{keperluan}}</strong>.</p>
<p>Demikian surat rekomendasi ini dibuat untuk dipergunakan sebagaimana mestinya.</p>',
                'form_fields' => [
                    ['label' => 'Lokasi Bidang Tanah', 'key' => 'lokasi_tanah', 'type' => 'textarea', 'placeholder' => 'Nama dusun atau lingkungan serta desa atau kelurahan lokasi tanah', 'is_required' => true],
                    ['label' => 'Perkiraan Luas Tanah', 'key' => 'luas_tanah', 'type' => 'text', 'placeholder' => '350 meter persegi', 'is_required' => true],
                    ['label' => 'Keperluan Administrasi', 'key' => 'keperluan', 'type' => 'textarea', 'placeholder' => 'Kelengkapan pendaftaran sertifikat BPN atau akta jual beli', 'is_required' => true],
                ],
                'requirement_items' => [
                    ['name' => 'Surat Keterangan Tanah Desa atau Kelurahan', 'description' => 'Sporadik atau keterangan riwayat tanah dari desa atau kelurahan', 'is_required' => true],
                    ['name' => 'Foto KTP Pemohon', 'description' => 'Foto KTP asli pemohon', 'is_required' => true],
                    ['name' => 'Foto Bukti Lunas PBB', 'description' => 'SPPT dan bukti bayar PBB tahun terakhir', 'is_required' => false],
                ],
                'aliases' => ['Surat Keterangan Tanah', 'PPAT Sementara'],
            ],
            'beda_identitas' => [
                'label' => 'Pengesahan Surat Keterangan Beda Identitas',
                'title' => 'Pengesahan Surat Keterangan Beda Identitas',
                'category' => 'Pemerintahan',
                'sort_order' => 12,
                'description' => 'Pengesahan keterangan perbedaan penulisan nama, tanggal lahir, atau data pada dokumen resmi yang telah diketahui desa atau kelurahan.',
                'requirements' => '<ol><li>Surat keterangan beda identitas dari desa atau kelurahan</li><li>KTP dan Kartu Keluarga</li><li>Dua dokumen pembanding yang berbeda datanya</li></ol>',
                'letter_code' => '400.12.2',
                'letter_title' => 'SURAT PENGESAHAN BEDA IDENTITAS',
                'letter_template' => '<p>Yang bertanda tangan di bawah ini {{signer_position}} {{village_name}}, Kabupaten {{regency_name}}, berdasarkan surat pengantar desa atau kelurahan menerangkan bahwa:</p>
<table>
    <tr><td style="width: 170px;">Nama Pemohon</td><td style="width: 14px;">:</td><td><strong>{{applicant_name}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{applicant_nik}}</td></tr>
    <tr><td>Dokumen Pertama</td><td>:</td><td>{{dokumen_a}}</td></tr>
    <tr><td>Dokumen Kedua</td><td>:</td><td>{{dokumen_b}}</td></tr>
</table>
<p>Kedua data yang tertulis berbeda pada dokumen tersebut di atas merujuk pada satu orang yang sama untuk keperluan: <strong>{{keperluan}}</strong>.</p>
<p>Demikian surat pengesahan ini dibuat untuk dipergunakan sebagaimana mestinya.</p>',
                'form_fields' => [
                    ['label' => 'Keterangan Dokumen Pertama', 'key' => 'dokumen_a', 'type' => 'text', 'placeholder' => 'Nama pada KTP tertulis Ahmad Yani', 'is_required' => true],
                    ['label' => 'Keterangan Dokumen Kedua', 'key' => 'dokumen_b', 'type' => 'text', 'placeholder' => 'Nama pada Ijazah tertulis Achmad Yani', 'is_required' => true],
                    ['label' => 'Keperluan Surat', 'key' => 'keperluan', 'type' => 'textarea', 'placeholder' => 'Perbaikan dokumen kepegawaian atau perbankan', 'is_required' => true],
                ],
                'requirement_items' => [
                    ['name' => 'Surat Keterangan Beda Identitas Desa atau Kelurahan', 'description' => 'Surat pengantar beda identitas dari desa atau kelurahan', 'is_required' => true],
                    ['name' => 'Foto KTP Pemohon', 'description' => 'Foto KTP asli pemohon', 'is_required' => true],
                    ['name' => 'Foto Dokumen Pembanding', 'description' => 'Dokumen lain yang memiliki perbedaan penulisan data', 'is_required' => true],
                ],
                'aliases' => ['Surat Keterangan Beda Identitas'],
            ],
        ];
    }

    /**
     * Seluruh preset template surat untuk dropdown Filament termasuk preset pengantar umum.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        $catalog = self::standardCatalog();
        $catalog['pengantar'] = [
            'label' => 'Surat Pengantar Umum',
            'title' => 'Surat Pengantar Umum',
            'category' => 'Perizinan dan Umum',
            'sort_order' => 13,
            'description' => 'Surat pengantar umum kecamatan untuk keperluan administrasi masyarakat.',
            'requirements' => '<ol><li>Surat pengantar dari desa atau kelurahan</li><li>KTP pemohon</li></ol>',
            'letter_code' => '400.12.2',
            'letter_title' => 'SURAT PENGANTAR',
            'letter_template' => '<p>Yang bertanda tangan di bawah ini {{signer_position}} {{village_name}}, Kabupaten {{regency_name}}, memberikan pengantar kepada:</p>
<table>
    <tr><td style="width: 170px;">Nama Lengkap</td><td style="width: 14px;">:</td><td><strong>{{applicant_name}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{applicant_nik}}</td></tr>
    <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>{{birth_place_date}}</td></tr>
    <tr><td>Jenis Kelamin</td><td>:</td><td>{{gender}}</td></tr>
    <tr><td>Pekerjaan</td><td>:</td><td>{{job}}</td></tr>
    <tr><td>Alamat</td><td>:</td><td>{{full_address}}</td></tr>
</table>
<p>Surat pengantar ini diberikan untuk keperluan: <strong>{{keperluan}}</strong>.</p>
<p>Demikian surat pengantar ini dibuat agar dapat dipergunakan sebagaimana mestinya.</p>',
            'form_fields' => [
                ['label' => 'Keperluan Surat', 'key' => 'keperluan', 'type' => 'textarea', 'placeholder' => 'Pengurusan administrasi pada instansi tingkat kabupaten', 'is_required' => true],
            ],
            'requirement_items' => [
                ['name' => 'Surat Pengantar Desa atau Kelurahan', 'description' => 'Pengantar awal dari desa atau kelurahan setempat', 'is_required' => true],
                ['name' => 'Foto KTP Pemohon', 'description' => 'Foto KTP asli yang terbaca jelas', 'is_required' => true],
            ],
            'aliases' => [],
        ];

        return $catalog;
    }

    /**
     * Pilihan label preset untuk dropdown Filament.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::all() as $key => $preset) {
            $options[$key] = $preset['label'];
        }

        return $options;
    }

    public static function get(string $key): ?array
    {
        return self::all()[$key] ?? null;
    }

    /**
     * Daftar placeholder standar yang dapat dipakai di dalam template surat.
     *
     * @return array<string, string>
     */
    public static function availablePlaceholders(): array
    {
        return [
            '{{applicant_name}}' => 'Nama lengkap pemohon',
            '{{applicant_nik}}' => 'NIK pemohon',
            '{{applicant_phone}}' => 'Nomor WhatsApp pemohon',
            '{{place_of_birth}}' => 'Tempat lahir pemohon',
            '{{date_of_birth}}' => 'Tanggal lahir pemohon',
            '{{birth_place_date}}' => 'Tempat dan tanggal lahir tergabung',
            '{{gender}}' => 'Jenis kelamin pemohon',
            '{{religion}}' => 'Agama pemohon',
            '{{marital_status}}' => 'Status perkawinan pemohon',
            '{{job}}' => 'Pekerjaan pemohon',
            '{{address}}' => 'Alamat domisili pemohon',
            '{{full_address}}' => 'Alamat lengkap tergabung',
            '{{rt}}' => 'Nomor RT',
            '{{rw}}' => 'Nomor RW',
            '{{village_name_detail}}' => 'Nama desa atau kelurahan pemohon',
            '{{letter_number}}' => 'Nomor surat resmi',
            '{{letter_date}}' => 'Tanggal surat terformat',
            '{{village_name}}' => 'Nama kecamatan',
            '{{district_name}}' => 'Nama kecamatan',
            '{{regency_name}}' => 'Nama kabupaten',
            '{{signer_name}}' => 'Nama penanda tangan',
            '{{signer_position}}' => 'Jabatan penanda tangan',
        ];
    }
}
