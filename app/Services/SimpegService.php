<?php

namespace App\Services;

use App\Exceptions\SimpegException;
use App\Models\Kecamatan;
use App\Models\Official;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class SimpegService
{
    public function __construct(
        private TenantContext $tenantContext,
    ) {}

    /**
     * Mengambil seluruh daftar pegawai pada satu unit kerja kecamatan dari API SIMPEG.
     *
     * @return list<array<string, mixed>>
     */
    public function fetchByUnit(string $unitId): array
    {
        $cleanUnitId = trim($unitId);
        if ($cleanUnitId === '') {
            throw new SimpegException('Kode unit kerja SIMPEG belum diatur untuk kecamatan ini.');
        }

        $baseUrl = rtrim((string) config('services.simpeg.base_url', 'https://apps.sinjaikab.go.id/api/pegawai'), '/');
        $timeout = max(5, (int) config('services.simpeg.timeout', 15));
        $verifySsl = (bool) config('services.simpeg.verify_ssl', true);

        try {
            $response = Http::timeout($timeout)
                ->withOptions(['verify' => $verifySsl])
                ->acceptJson()
                ->get("{$baseUrl}/get_pegawai", ['unit_id' => $cleanUnitId]);
        } catch (Throwable $e) {
            throw new SimpegException('Gagal terhubung ke API SIMPEG: '.$e->getMessage(), 0, $e);
        }

        $body = $response->body();

        if (
            $response->status() === 429
            || stripos($body, 'Too Many Requests') !== false
            || stripos($body, 'Rate Limit') !== false
        ) {
            throw new SimpegException('Batas permintaan API SIMPEG terlampaui (Rate Limit). Coba beberapa saat lagi.');
        }

        if (! $response->successful()) {
            throw new SimpegException("API SIMPEG mengembalikan status {$response->status()}.");
        }

        $decoded = $response->json();
        if (! is_array($decoded)) {
            throw new SimpegException('Respons API SIMPEG tidak valid.');
        }

        if (isset($decoded['error'])) {
            throw new SimpegException((string) $decoded['error']);
        }

        return array_values(array_filter($decoded, 'is_array'));
    }

    private const EXCLUDED_KELURAHAN_KEYWORDS = [
        'kelurahan',
        'bongki',
        'biringere',
        'lappa',
        'balangnipa',
        'alehanuae',
        'lamatti rilau',
        'samataring',
        'samaenre',
        'sangiasseri',
        'balakia',
        'tassililu',
        'pasir putih',
        'mannanti',
    ];

    /**
     * Menyaring pegawai milik kantor kecamatan (mengecualikan pegawai kelurahan) dan hanya mengambil field yang diizinkan.
     *
     * @param  list<array<string, mixed>>  $rows
     * @return list<array{
     *     nip: string,
     *     name: string,
     *     position: string,
     *     rank: ?string,
     *     is_plt: bool,
     *     level: int,
     *     simpeg_jabatan_id: ?string,
     *     simpeg_atasan_id: ?string,
     * }>
     */
    public function filterForKecamatan(array $rows, ?string $keyword = null): array
    {
        $filteredByNip = [];

        foreach ($rows as $row) {
            $jabatanNama = trim((string) ($row['jabatan_nama'] ?? $row['jabatan'] ?? ''));
            $jabatanGrup = trim((string) ($row['jabatan_grup'] ?? ''));
            $haystack = mb_strtolower($jabatanNama.' '.$jabatanGrup);

            $isKelurahanStaff = false;
            foreach (self::EXCLUDED_KELURAHAN_KEYWORDS as $excludedKeyword) {
                if (str_contains($haystack, $excludedKeyword)) {
                    $isKelurahanStaff = true;
                    break;
                }
            }

            if ($isKelurahanStaff) {
                continue;
            }

            $nip = preg_replace('/\D/', '', (string) ($row['nip'] ?? ''));
            $name = $this->normalizeName((string) ($row['nama'] ?? ''));
            if ($nip === '' || $name === '') {
                continue;
            }

            $position = $this->normalizePosition($jabatanNama !== '' ? $jabatanNama : 'Staf Kecamatan', $keyword);
            $eselon = trim((string) ($row['jabatan_jenis_eselon'] ?? '')) ?: null;
            $statusId = (int) ($row['jabatan_status_id'] ?? 1);
            $isPlt = $statusId === 2
                || str_starts_with(mb_strtolower($position), 'plt')
                || str_starts_with(mb_strtolower($position), 'plh');

            $rank = $this->normalizeRank(
                (string) ($row['pangkat_nama'] ?? ''),
                (string) ($row['pangkat_golruang'] ?? '')
            );

            $candidate = [
                'nip' => $nip,
                'name' => $name,
                'position' => $position,
                'rank' => $rank,
                'is_plt' => $isPlt,
                'level' => $this->determineLevel($position, $eselon),
                'simpeg_jabatan_id' => isset($row['jabatan_id']) ? (string) $row['jabatan_id'] : null,
                'simpeg_atasan_id' => isset($row['jabatan_atasan_id']) ? (string) $row['jabatan_atasan_id'] : null,
            ];

            // Prioritaskan jabatan definitif dibanding Plt/Plh jika NIP muncul ganda
            if (isset($filteredByNip[$nip])) {
                $existing = $filteredByNip[$nip];
                if (! $existing['is_plt'] && $candidate['is_plt']) {
                    continue;
                }
                if ($existing['is_plt'] === $candidate['is_plt'] && $existing['level'] <= $candidate['level']) {
                    continue;
                }
            }

            $filteredByNip[$nip] = $candidate;
        }

        $filtered = array_values($filteredByNip);

        usort($filtered, fn (array $a, array $b) => [$a['level'], $a['name']] <=> [$b['level'], $b['name']]);

        return $filtered;
    }

    /**
     * Menentukan tingkat hierarki jabatan di kecamatan berdasarkan jabatan dan eselon.
     */
    public function determineLevel(string $position, ?string $eselon): int
    {
        $lower = mb_strtolower($position);

        if ((preg_match('/\bcamat\b/', $lower) && ! str_contains($lower, 'sekretaris') && ! str_contains($lower, 'wakil')) || $eselon === 'III.a') {
            return 1;
        }

        if (str_contains($lower, 'sekretaris') || $eselon === 'III.b') {
            return 2;
        }

        if (
            str_contains($lower, 'kepala seksi')
            || str_contains($lower, 'kepala sub bagian')
            || str_contains($lower, 'kasubag')
            || preg_match('/\bkasi\b/', $lower)
            || in_array($eselon, ['IV.a', 'IV.b'], true)
        ) {
            return 3;
        }

        return 4;
    }

    /**
     * Menyinkronkan data ASN satu kecamatan dari API SIMPEG ke tabel officials.
     *
     * @param  list<array<string, mixed>>|null  $prefetchedUnitRows
     * @return array{synced: int, deactivated: int, total_unit: int}
     */
    public function syncForKecamatan(Kecamatan $kecamatan, ?array $prefetchedUnitRows = null): array
    {
        $unitId = trim((string) $kecamatan->simpeg_unit_id);
        if ($unitId === '') {
            throw new SimpegException("Kode unit SIMPEG untuk Kecamatan {$kecamatan->name} masih kosong.");
        }

        $keyword = trim((string) ($kecamatan->simpeg_keyword ?: $kecamatan->name));
        $unitRows = $prefetchedUnitRows ?? $this->fetchByUnit($unitId);
        $items = $this->filterForKecamatan($unitRows, $keyword);

        $transferredNips = app(OfficialTransferService::class)->getTransferredNips($kecamatan->id);
        if ($transferredNips !== []) {
            $items = array_values(array_filter(
                $items,
                fn (array $item): bool => ! isset($transferredNips[$item['nip']])
            ));
        }

        $previousTenant = $this->tenantContext->get();
        $this->tenantContext->set($kecamatan);

        try {
            $activeNips = [];
            $officialsByJabatanId = [];
            $atasanMap = [];
            $order = 1;

            foreach ($items as $item) {
                $activeNips[] = $item['nip'];

                $official = Official::withTrashed()
                    ->where('kecamatan_id', $kecamatan->id)
                    ->where('nip', $item['nip'])
                    ->first();

                $attributes = [
                    'kecamatan_id' => $kecamatan->id,
                    'nip' => $item['nip'],
                    'name' => $item['name'],
                    'position' => $item['position'],
                    'is_plt' => $item['is_plt'],
                    'level' => $item['level'],
                    'order' => $order++,
                    'source' => 'simpeg',
                    'simpeg_jabatan_id' => $item['simpeg_jabatan_id'],
                    'synced_at' => now(),
                ];

                if ($official) {
                    $official->fill($attributes);
                    if ($official->trashed()) {
                        $official->deleted_at = null;
                    }
                    $official->save();
                } else {
                    $official = Official::create($attributes);
                }

                if (! empty($item['simpeg_jabatan_id'])) {
                    $officialsByJabatanId[$item['simpeg_jabatan_id']] = $official;
                }
                if (! empty($item['simpeg_atasan_id'])) {
                    $atasanMap[$official->id] = $item['simpeg_atasan_id'];
                }
            }

            $deactivated = Official::query()
                ->where('kecamatan_id', $kecamatan->id)
                ->where('source', 'simpeg')
                ->when($activeNips !== [], fn ($q) => $q->whereNotIn('nip', $activeNips))
                ->delete();

            // Susun relasi atasan-bawahan otomatis setelah seluruh pegawai tersimpan
            $syncedOfficials = Official::query()
                ->where('kecamatan_id', $kecamatan->id)
                ->where('source', 'simpeg')
                ->orderBy('level')
                ->orderBy('order')
                ->get();

            $camat = $syncedOfficials->firstWhere('level', 1);
            $sekcam = $syncedOfficials->firstWhere('level', 2);

            foreach ($syncedOfficials as $official) {
                $parentId = null;

                if ($official->level === 2 || $official->level === 3) {
                    $parentId = $camat?->id;
                } elseif ($official->level >= 4) {
                    $atasanJabatanId = $atasanMap[$official->id] ?? null;
                    if ($atasanJabatanId && isset($officialsByJabatanId[$atasanJabatanId])) {
                        $candidate = $officialsByJabatanId[$atasanJabatanId];
                        if ($candidate->id !== $official->id) {
                            $parentId = $candidate->id;
                        }
                    }
                    $parentId ??= $sekcam?->id ?? $camat?->id;
                }

                if ($official->parent_id !== $parentId) {
                    $official->parent_id = $parentId;
                    $official->save();
                }
            }

            return [
                'synced' => count($items),
                'deactivated' => $deactivated,
                'total_unit' => count($unitRows),
            ];
        } finally {
            $this->tenantContext->set($previousTenant);
        }
    }

    /**
     * Menyinkronkan seluruh kecamatan aktif.
     *
     * @return array<string, array{synced: int, deactivated: int, total_unit: int}|array{error: string}>
     */
    public function syncAllKecamatans(): array
    {
        $kecamatans = Kecamatan::query()
            ->where('is_active', true)
            ->whereNotNull('simpeg_unit_id')
            ->where('simpeg_unit_id', '!=', '')
            ->orderBy('name')
            ->get();

        $results = [];

        foreach ($kecamatans as $kecamatan) {
            try {
                $results[$kecamatan->slug] = $this->syncForKecamatan($kecamatan);
            } catch (Throwable $e) {
                $results[$kecamatan->slug] = ['error' => $e->getMessage()];
            }
        }

        return $results;
    }

    /**
     * Menormalkan penulisan jabatan ASN dari API SIMPEG menjadi format baku yang seragam.
     */
    public function normalizePosition(string $raw, ?string $kecamatanKeyword = null): string
    {
        $clean = trim((string) preg_replace('/\s+/', ' ', $raw));
        if ($clean === '') {
            return 'Staf Kecamatan';
        }

        $mandatePrefix = '';
        if (preg_match('/^(Plt|Plh)\.?\s+/iu', $clean, $matches)) {
            $mandatePrefix = ucfirst(mb_strtolower($matches[1])).'. ';
            $clean = trim((string) substr($clean, strlen($matches[0])));
        }

        if (preg_match('/^Camat\b/iu', $clean)) {
            $clean = 'Camat';
        } elseif (preg_match('/^Sekretaris\s+(?:Camat|Kecamatan|Kec\.?)\b/iu', $clean)) {
            $clean = 'Sekretaris Kecamatan';
        } else {
            $clean = (string) preg_replace('/\bSub\s*Bag\.?\b/iu', 'Sub Bagian', $clean);
            $clean = trim((string) preg_replace('/\s+(?:Pada\s+)?(?:Kantor\s+)?(?:Kec\.?|Kecamatan)\b.*$/iu', '', $clean));

            $keyword = trim((string) $kecamatanKeyword);
            if ($keyword !== '') {
                $stripped = trim((string) preg_replace('/\s+(?:Pada\s+)?(?:Kantor\s+)?'.preg_quote($keyword, '/').'$/iu', '', $clean));
                if ($stripped !== '') {
                    $clean = $stripped;
                }
            }
        }

        $titled = Str::title(mb_strtolower($clean));
        $titled = (string) preg_replace_callback('/(?<=\s)(Dan|Di|Pada|Atau|Untuk|Serta|Yang|Dari|Ke)(?=\s)/u', function (array $matches): string {
            return mb_strtolower($matches[1]);
        }, $titled);
        $titled = str_replace(
            ['Pemberdayan', 'Pelayanaan', 'Pembengunan', 'Tehnis', 'Pengelolah', 'Kesejahtraan', 'Ketentraman', 'Masayarakat'],
            ['Pemberdayaan', 'Pelayanan', 'Pembangunan', 'Teknis', 'Pengolah', 'Kesejahteraan', 'Ketenteraman', 'Masyarakat'],
            $titled
        );
        $titled = str_replace(
            'Kepala Seksi Pembangunan Pemberdayaan Masyarakat',
            'Kepala Seksi Pembangunan dan Pemberdayaan Masyarakat',
            $titled
        );

        return trim($mandatePrefix.$titled) ?: 'Staf Kecamatan';
    }

    /**
     * Menormalkan penulisan nama pegawai dan gelar akademik dari API SIMPEG.
     */
    public function normalizeName(string $raw): string
    {
        $clean = trim((string) preg_replace('/\s+/', ' ', $raw));
        $clean = trim((string) preg_replace('/\.{2,}/', '.', $clean));
        if ($clean === '') {
            return '';
        }

        // Sisipkan koma jika gelar menempel di akhir nama tanpa koma (mis. "NAMA.SE", "NAMA S.IP.", "NAMA S. Ak")
        if (! str_contains($clean, ',')) {
            $clean = (string) preg_replace(
                '/^(.+?)(?:\s+|\.)((?:(?:S\.\s*[A-Za-z.]+|SE\.?|SH\.?|SP\.?|ST\.?|M\.\s*[A-Za-z.]+|MM\.?|A\.?\s*Md(?:\.[A-Za-z.]+)?|AMK\.?|Ns\.?)(?:\s+(?:S\.\s*[A-Za-z.]+|M\.\s*[A-Za-z.]+|MM\.?|A\.?\s*Md(?:\.[A-Za-z.]+)?|AMK\.?|Ns\.?))*))$/iu',
                '$1, $2',
                $clean
            );
        }

        $segments = array_values(array_filter(array_map('trim', explode(',', $clean)), fn (string $s): bool => $s !== ''));
        $rawName = array_shift($segments) ?? '';

        // Pisahkan inisial atau singkatan gelar depan yang menempel pada kata berikutnya (mis. "A.OJA", "Hj.andi")
        $rawName = (string) preg_replace('/\b(Muh|Drs|Dra|Dr|Ir|Hj|St|Abd|Mhd|[A-Za-z])\.([A-Za-z]{2,})/iu', '$1. $2', $rawName);

        // Hapus titik nyasar di akhir kata nama lengkap (> 2 huruf, kecuali singkatan baku)
        $abbreviations = ['muh', 'st', 'drs', 'dra', 'dr', 'ir', 'hj', 'is', 'abd', 'mhd'];
        $words = preg_split('/\s+/', trim($rawName)) ?: [];
        $normalizedWords = [];
        foreach ($words as $word) {
            if (preg_match('/^([A-Za-z]{3,})\.$/u', $word, $match)) {
                if (! in_array(mb_strtolower($match[1]), $abbreviations, true)) {
                    $word = $match[1];
                }
            }
            $normalizedWords[] = $this->formatNameWord($word);
        }
        $formattedName = implode(' ', array_filter($normalizedWords, fn (string $w): bool => $w !== ''));

        if ($segments === []) {
            return $formattedName;
        }

        $degreeMap = [
            'se' => 'S.E.',
            'sh' => 'S.H.',
            'sp' => 'S.P.',
            'st' => 'S.T.',
            'sip' => 'S.IP.',
            'ssos' => 'S.Sos.',
            'sstp' => 'S.STP.',
            'spd' => 'S.Pd.',
            'spdi' => 'S.Pd.I.',
            'spsi' => 'S.Psi.',
            'sap' => 'S.AP.',
            'skep' => 'S.Kep.',
            'skepns' => 'S.Kep., Ns.',
            'ns' => 'Ns.',
            'skom' => 'S.Kom.',
            'skm' => 'S.KM.',
            'sag' => 'S.Ag.',
            'spi' => 'S.Pi.',
            'spt' => 'S.Pt.',
            'ssi' => 'S.Si.',
            'sak' => 'S.Ak.',
            'san' => 'S.AN.',
            'skomi' => 'S.Kom.I.',
            'sipust' => 'S.I.Pust.',
            'strp' => 'S.Tr.P.',
            'strip' => 'S.Tr.IP.',
            'mm' => 'M.M.',
            'msi' => 'M.Si.',
            'mh' => 'M.H.',
            'mpd' => 'M.Pd.',
            'map' => 'M.A.P.',
            'madmkp' => 'M.Adm.KP.',
            'ap' => 'AP.',
            'amd' => 'A.Md.',
            'amdkep' => 'A.Md.Kep.',
            'amdkom' => 'A.Md.Kom.',
            'amk' => 'AMK.',
            'km' => 'KM.',
        ];

        $formattedDegrees = [];
        foreach ($segments as $segment) {
            $compactKey = mb_strtolower((string) preg_replace('/[^a-zA-Z0-9]/', '', $segment));
            if ($compactKey !== '' && isset($degreeMap[$compactKey])) {
                $formattedDegrees[] = $degreeMap[$compactKey];

                continue;
            }

            // Pecah beberapa gelar yang dipisahkan spasi atau titik tanpa koma (mis. "S.Pd M.Si", "S.Pi.M.Si", "AP.MH")
            $subParts = preg_split('/(?:\s+|\.)(?=(?:S\.|M\.|A\.?Md|Ns\b|AMK\b|SE\b|SH\b|SP\b|ST\b|MM\b|MH\b))/iu', trim($segment)) ?: [];
            if (count($subParts) > 1) {
                foreach ($subParts as $subPart) {
                    $subKey = mb_strtolower((string) preg_replace('/[^a-zA-Z0-9]/', '', $subPart));
                    $formattedDegrees[] = ($subKey !== '' && isset($degreeMap[$subKey]))
                        ? $degreeMap[$subKey]
                        : trim($subPart);
                }
            } else {
                $formattedDegrees[] = trim($segment);
            }
        }

        return $formattedName.', '.implode(', ', $formattedDegrees);
    }

    private function formatNameWord(string $word): string
    {
        if ($word === '') {
            return '';
        }

        // Pertahankan inisial murni tanpa vokal seperti "GS"
        if (preg_match('/^[A-Z]{2,3}$/', $word) && ! preg_match('/[AEIOU]/', $word)) {
            return $word;
        }

        $lower = mb_strtolower($word);

        return mb_strtoupper(mb_substr($lower, 0, 1)).mb_substr($lower, 1);
    }

    /**
     * Menormalkan penulisan pangkat dan golongan ASN (mengubah "Tk. 1" menjadi "Tk. I").
     */
    public function normalizeRank(?string $pangkatNama, ?string $pangkatGol): ?string
    {
        $nama = trim((string) preg_replace('/\s+/', ' ', (string) $pangkatNama));
        $gol = trim((string) preg_replace('/\s+/', ' ', (string) $pangkatGol));

        if ($nama !== '') {
            $nama = (string) preg_replace('/\bTk\.?\s*1\b/iu', 'Tk. I', $nama);
        }

        return implode(', ', array_values(array_filter([$nama, $gol], fn (string $v): bool => $v !== ''))) ?: null;
    }
}
