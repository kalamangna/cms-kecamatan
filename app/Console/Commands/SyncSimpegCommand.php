<?php

namespace App\Console\Commands;

use App\Exceptions\SimpegException;
use App\Models\Kecamatan;
use App\Services\SimpegService;
use Illuminate\Console\Command;

class SyncSimpegCommand extends Command
{
    protected $signature = 'simpeg:sync {--kecamatan= : Slug kecamatan tertentu yang akan disinkronkan}';

    protected $description = 'Sinkronkan struktur pejabat ASN kecamatan dari API SIMPEG';

    public function handle(SimpegService $simpegService): int
    {
        $slug = trim((string) $this->option('kecamatan'));

        if ($slug !== '') {
            $kecamatan = Kecamatan::where('slug', $slug)->first();
            if (! $kecamatan) {
                $this->error("Kecamatan dengan slug '{$slug}' tidak ditemukan.");

                return self::FAILURE;
            }

            try {
                $summary = $simpegService->syncForKecamatan($kecamatan);
                $this->info("Kecamatan {$kecamatan->name}: {$summary['synced']} pegawai disinkronkan, {$summary['deactivated']} dinonaktifkan.");

                return self::SUCCESS;
            } catch (SimpegException $e) {
                $this->error("Gagal menyinkronkan Kecamatan {$kecamatan->name}: {$e->getMessage()}");

                return self::FAILURE;
            }
        }

        $results = $simpegService->syncAllKecamatans();
        $hasFailure = false;

        foreach ($results as $kecSlug => $summary) {
            if (isset($summary['error'])) {
                $hasFailure = true;
                $this->warn("{$kecSlug}: {$summary['error']}");
            } else {
                $this->info("{$kecSlug}: {$summary['synced']} disinkronkan, {$summary['deactivated']} dinonaktifkan.");
            }
        }

        return $hasFailure ? self::FAILURE : self::SUCCESS;
    }
}
