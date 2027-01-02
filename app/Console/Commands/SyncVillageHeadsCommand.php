<?php

namespace App\Console\Commands;

use App\Models\Kecamatan;
use App\Models\VillageDirectory;
use App\Services\TenantContext;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Throwable;

class SyncVillageHeadsCommand extends Command
{
    protected $signature = 'kecamatan:sync-heads
        {--slug= : Slug kecamatan tertentu yang akan disinkronkan}
        {--dry-run : Tampilkan perubahan tanpa menyimpan ke basis data}';

    protected $description = 'Sinkronkan nama Kepala Desa dan Lurah di direktori kecamatan dari endpoint telemetri portal desa/kelurahan';

    public function handle(TenantContext $tenantContext): int
    {
        $token = (string) config('services.monitoring.token');
        if ($token === '') {
            $this->error('MONITORING_API_KEY belum dikonfigurasi.');

            return self::FAILURE;
        }

        $slug = trim((string) $this->option('slug'));
        $dryRun = (bool) $this->option('dry-run');
        $verifySsl = (bool) config('services.official_transfer.verify_ssl', true);

        $kecamatans = $slug !== ''
            ? Kecamatan::query()->where('slug', $slug)->get()
            : Kecamatan::query()->where('is_active', true)->orderBy('name')->get();

        if ($kecamatans->isEmpty()) {
            $this->error($slug !== ''
                ? "Kecamatan dengan slug '{$slug}' tidak ditemukan."
                : 'Tidak ada kecamatan aktif.');

            return self::FAILURE;
        }

        $updated = 0;
        $unchanged = 0;
        $skipped = 0;
        $previousTenant = $tenantContext->get();

        try {
            foreach ($kecamatans as $kecamatan) {
                $tenantContext->set($kecamatan);

                $directories = VillageDirectory::query()
                    ->where('is_active', true)
                    ->whereNotNull('website_url')
                    ->orderBy('name')
                    ->get();

                foreach ($directories as $directory) {
                    $baseUrl = rtrim(trim((string) $directory->website_url), '/');
                    if (! preg_match('#^https?://[^/\s]+#i', $baseUrl)) {
                        $skipped++;

                        continue;
                    }

                    $remoteName = $this->fetchHeadOfficialName($baseUrl, $token, $verifySsl);
                    if ($remoteName === null) {
                        $skipped++;

                        continue;
                    }

                    if ($remoteName === trim((string) $directory->head_name)) {
                        $unchanged++;

                        continue;
                    }

                    $this->line(sprintf(
                        '[%s] %s: "%s" -> "%s"%s',
                        $kecamatan->slug,
                        $directory->name,
                        $directory->head_name ?? '-',
                        $remoteName,
                        $dryRun ? ' (dry-run)' : '',
                    ));

                    if (! $dryRun) {
                        $directory->update(['head_name' => $remoteName]);
                    }

                    $updated++;
                }
            }
        } finally {
            $tenantContext->set($previousTenant);
        }

        $this->info("Selesai — Diperbarui: {$updated}, Tetap: {$unchanged}, Dilewati/gagal: {$skipped}.");

        return self::SUCCESS;
    }

    private function fetchHeadOfficialName(string $baseUrl, string $token, bool $verifySsl): ?string
    {
        try {
            $response = Http::timeout(5)
                ->withOptions(['verify' => $verifySsl])
                ->withHeaders(['X-Monitoring-Key' => $token])
                ->acceptJson()
                ->get($baseUrl.'/api/v1/internal/telemetry');

            if (! $response->successful()) {
                return null;
            }

            $name = trim((string) ($response->json('head_official.name') ?? ''));

            return $name !== '' ? mb_substr($name, 0, 255) : null;
        } catch (Throwable) {
            return null;
        }
    }
}
