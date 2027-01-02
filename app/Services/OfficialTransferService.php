<?php

namespace App\Services;

use App\Models\Official;
use App\Models\Setting;
use App\Models\VillageDirectory;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class OfficialTransferService
{
    public const SETTING_KEY = 'simpeg_transferred_nips';

    /**
     * Mengambil daftar NIP yang sedang dipindahkan ke kelurahan untuk kecamatan tertentu.
     *
     * @return array<string, array{
     *     name: string,
     *     position: string,
     *     level: int,
     *     village_directory_id: int,
     *     kelurahan_name: string,
     *     website_url: string,
     *     transferred_at: string,
     * }>
     */
    public function getTransferredNips(int $kecamatanId): array
    {
        $raw = Setting::withoutGlobalScope('kecamatan')
            ->where('kecamatan_id', $kecamatanId)
            ->where('key', self::SETTING_KEY)
            ->value('value');

        if (! is_string($raw) || trim($raw) === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Memindahkan pegawai kecamatan ke portal kelurahan tujuan dan mengecualikannya dari sinkronisasi kecamatan.
     */
    public function transferToKelurahan(Official $official, VillageDirectory $kelurahan): void
    {
        $nip = preg_replace('/\D/', '', (string) $official->nip);
        if ($nip === '') {
            throw new RuntimeException('Pegawai harus memiliki NIP untuk dipindahkan ke kelurahan.');
        }

        if ($kelurahan->type !== 'kelurahan' || blank($kelurahan->website_url)) {
            throw new RuntimeException('Kelurahan tujuan belum memiliki tautan portal resmi yang valid.');
        }

        $targetLevel = (int) $official->level <= 3 ? (int) $official->level : 5;

        $this->postToKelurahan($kelurahan->website_url, '/api/v1/internal/officials/transfer', [
            'nip' => $nip,
            'name' => $official->name,
            'position' => $official->position,
            'rank' => $official->rank,
            'level' => $targetLevel,
        ]);

        $map = $this->getTransferredNips((int) $official->kecamatan_id);
        $map[$nip] = [
            'name' => (string) $official->name,
            'position' => (string) $official->position,
            'level' => (int) $official->level,
            'village_directory_id' => $kelurahan->id,
            'kelurahan_name' => $kelurahan->name,
            'website_url' => (string) $kelurahan->website_url,
            'transferred_at' => now()->toIso8601String(),
        ];

        $this->saveTransferredNips((int) $official->kecamatan_id, $map);

        $official->delete();
        $this->clearOfficialsCache();
    }

    /**
     * Memindahkan pegawai yang sudah ditransfer dari satu kelurahan ke kelurahan lain.
     */
    public function moveBetweenKelurahans(int $kecamatanId, string $nip, VillageDirectory $targetKelurahan): void
    {
        $cleanNip = preg_replace('/\D/', '', $nip);
        $map = $this->getTransferredNips($kecamatanId);
        $entry = $map[$cleanNip] ?? null;

        if (! $entry) {
            throw new RuntimeException('Data pemindahan pegawai tidak ditemukan.');
        }

        if ($targetKelurahan->type !== 'kelurahan' || blank($targetKelurahan->website_url)) {
            throw new RuntimeException('Kelurahan tujuan belum memiliki tautan portal resmi yang valid.');
        }

        if ((int) ($entry['village_directory_id'] ?? 0) === $targetKelurahan->id) {
            throw new RuntimeException('Pegawai sudah berada di kelurahan tujuan tersebut.');
        }

        $oldUrl = (string) ($entry['website_url'] ?? '');
        $oldKelurahanName = (string) ($entry['kelurahan_name'] ?? 'kelurahan lama');
        $targetLevel = (int) ($entry['level'] ?? 5) <= 3 ? (int) $entry['level'] : 5;

        // Transfer ke tujuan dulu agar pegawai tidak hilang dari kelurahan lama jika permintaan gagal
        $this->postToKelurahan($targetKelurahan->website_url, '/api/v1/internal/officials/transfer', [
            'nip' => $cleanNip,
            'name' => (string) $entry['name'],
            'position' => (string) $entry['position'],
            'level' => $targetLevel,
        ]);

        $map[$cleanNip]['village_directory_id'] = $targetKelurahan->id;
        $map[$cleanNip]['kelurahan_name'] = $targetKelurahan->name;
        $map[$cleanNip]['website_url'] = (string) $targetKelurahan->website_url;
        $map[$cleanNip]['transferred_at'] = now()->toIso8601String();

        $this->saveTransferredNips($kecamatanId, $map);

        if ($oldUrl !== '') {
            try {
                $this->postToKelurahan($oldUrl, '/api/v1/internal/officials/revoke', [
                    'nip' => $cleanNip,
                ]);
            } catch (Throwable $e) {
                throw new RuntimeException(
                    "Pegawai sudah dipindahkan ke {$targetKelurahan->name}, tetapi gagal mencabut data di {$oldKelurahanName}: {$e->getMessage()}",
                    0,
                    $e,
                );
            }
        }
    }

    /**
     * Mengembalikan pegawai yang dipindahkan ke kelurahan kembali ke daftar aparatur kecamatan.
     */
    public function returnToKecamatan(int $kecamatanId, string $nip, bool $forceLocal = false): void
    {
        $cleanNip = preg_replace('/\D/', '', $nip);
        $map = $this->getTransferredNips($kecamatanId);
        $entry = $map[$cleanNip] ?? null;

        if (! $entry) {
            throw new RuntimeException('Data pemindahan pegawai tidak ditemukan.');
        }

        $oldUrl = (string) ($entry['website_url'] ?? '');
        if ($oldUrl !== '' && ! $forceLocal) {
            $this->postToKelurahan($oldUrl, '/api/v1/internal/officials/revoke', [
                'nip' => $cleanNip,
            ]);
        }

        unset($map[$cleanNip]);
        $this->saveTransferredNips($kecamatanId, $map);

        $official = Official::withoutGlobalScope('kecamatan')
            ->withTrashed()
            ->where('kecamatan_id', $kecamatanId)
            ->where('nip', $cleanNip)
            ->first();

        if ($official && $official->trashed()) {
            $official->restore();
        }

        $this->clearOfficialsCache();
    }

    private function saveTransferredNips(int $kecamatanId, array $map): void
    {
        Setting::withoutGlobalScope('kecamatan')->updateOrCreate(
            ['kecamatan_id' => $kecamatanId, 'key' => self::SETTING_KEY],
            ['value' => json_encode($map, JSON_UNESCAPED_UNICODE)]
        );
    }

    private function postToKelurahan(string $baseUrl, string $path, array $payload): void
    {
        $dedicatedToken = (string) config('services.official_transfer.token');
        // shortcut: fallback ke MONITORING_API_KEY selama transisi, hapus setelah OFFICIAL_TRANSFER_TOKEN terpasang di server
        $token = $dedicatedToken !== '' ? $dedicatedToken : (string) config('services.monitoring.token');
        if ($token === '') {
            throw new RuntimeException('Token API internal (OFFICIAL_TRANSFER_TOKEN / MONITORING_API_KEY) belum dikonfigurasi.');
        }

        $headerName = $dedicatedToken !== '' ? 'X-Official-Transfer-Key' : 'X-Monitoring-Key';
        $url = rtrim($baseUrl, '/').$path;

        try {
            $response = Http::timeout(10)
                ->withOptions(['verify' => (bool) config('services.official_transfer.verify_ssl', true)])
                ->withHeaders([$headerName => $token])
                ->acceptJson()
                ->post($url, $payload);
        } catch (Throwable $e) {
            throw new RuntimeException('Gagal terhubung ke portal kelurahan: '.$e->getMessage(), 0, $e);
        }

        if (! $response->successful()) {
            $message = (string) ($response->json('message') ?? "Status HTTP {$response->status()}");
            throw new RuntimeException("Portal kelurahan menolak permintaan: {$message}");
        }
    }

    private function clearOfficialsCache(): void
    {
        try {
            Cache::forget(app(TenantContext::class)->cacheKey('officials_tree_and_list'));
            Cache::forget(app(TenantContext::class)->cacheKey('home_page_data_'.date('Y')));
        } catch (Throwable) {
        }
    }
}
