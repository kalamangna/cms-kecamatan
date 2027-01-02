<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Kecamatan;
use App\Models\Setting;
use App\Services\LetterNumberService;
use App\Services\ServiceStandardizationService;
use App\Services\TenantContext;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class InitKecamatanCommand extends Command
{
    protected $signature = 'kecamatan:init
        {slug? : Slug kecamatan tertentu yang akan diinisialisasi}
        {--all : Inisialisasi seluruh kecamatan aktif}';

    protected $description = 'Menyiapkan pengaturan dasar, kategori berita, dan 12 layanan standar PATEN untuk kecamatan';

    public function handle(
        TenantContext $tenantContext,
        ServiceStandardizationService $serviceStandardizer,
    ): int {
        $slug = trim((string) $this->argument('slug'));
        $initAll = (bool) $this->option('all');

        if ($slug === '' && ! $initAll) {
            $this->error('Tentukan slug kecamatan atau gunakan opsi --all.');

            return self::FAILURE;
        }

        $targets = $initAll
            ? Kecamatan::query()->where('is_active', true)->orderBy('name')->get()
            : Kecamatan::query()->where('slug', $slug)->get();

        if ($targets->isEmpty()) {
            $this->error($slug !== ''
                ? "Kecamatan dengan slug '{$slug}' tidak ditemukan."
                : 'Tidak ada kecamatan aktif yang ditemukan.');

            return self::FAILURE;
        }

        $spatialBySlug = $this->loadSpatialBySlug();
        $previousTenant = $tenantContext->get();

        try {
            foreach ($targets as $kecamatan) {
                $tenantContext->set($kecamatan);

                $defaultCode = $kecamatan->code
                    ?: strtoupper(substr((string) preg_replace('/[^a-zA-Z]/', '', $kecamatan->slug), 0, 3));

                $settings = [
                    'village_name' => $kecamatan->name,
                    'regency_name' => 'Kabupaten Sinjai',
                    'province_name' => 'Sulawesi Selatan',
                    'primary_color' => '#6366f1',
                    'tte_village_code' => $defaultCode,
                    'tte_letter_number_format' => LetterNumberService::DEFAULT_FORMAT,
                ];

                if ($spatial = $spatialBySlug[$kecamatan->slug] ?? null) {
                    $totalArea = 0.0;
                    $hasArea = false;

                    foreach ($spatial['areas'] ?? [] as $area) {
                        if (is_numeric($area['area_sq_km'] ?? null)) {
                            $totalArea += (float) $area['area_sq_km'];
                            $hasArea = true;
                        }
                    }

                    $spatialDefaults = [
                        'village_area' => $hasArea ? number_format($totalArea, 2, ',', '') : null,
                        'village_postal_code' => $spatial['postal_code'] ?? null,
                        'village_latitude' => ($spatial['latitude'] ?? null) !== null ? (string) $spatial['latitude'] : null,
                        'village_longitude' => ($spatial['longitude'] ?? null) !== null ? (string) $spatial['longitude'] : null,
                        'village_geojson' => is_array($spatial['geojson'] ?? null)
                            ? json_encode($spatial['geojson'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                            : null,
                    ];

                    foreach ($spatialDefaults as $key => $value) {
                        if ($value !== null && $value !== '') {
                            $settings[$key] = $value;
                        }
                    }
                }

                foreach ($settings as $key => $value) {
                    $existing = Setting::where('kecamatan_id', $kecamatan->id)
                        ->where('key', $key)
                        ->first();

                    if ($existing === null) {
                        Setting::create([
                            'kecamatan_id' => $kecamatan->id,
                            'key' => $key,
                            'value' => $value,
                        ]);

                        continue;
                    }

                    if (trim((string) $existing->value) === '') {
                        $existing->update(['value' => $value]);
                    }
                }

                foreach (['Berita Utama', 'Program Kecamatan'] as $catName) {
                    Category::withTrashed()->firstOrCreate(
                        ['kecamatan_id' => $kecamatan->id, 'slug' => Str::slug($catName)],
                        ['name' => $catName]
                    );
                }

                $serviceSummary = $serviceStandardizer->standardize();

                $this->info(sprintf(
                    '[%s] Siap — Layanan ditambahkan: %d, diperbarui: %d.',
                    $kecamatan->slug,
                    $serviceSummary['created'],
                    $serviceSummary['updated'],
                ));
            }
        } finally {
            $tenantContext->set($previousTenant);
        }

        return self::SUCCESS;
    }

    /**
     * @return array<string, array{latitude?: float|int|null, longitude?: float|int|null, postal_code?: ?string, geojson?: mixed, areas?: array<string, array{area_sq_km?: float|int|null, geojson?: mixed}>}>
     */
    private function loadSpatialBySlug(): array
    {
        $path = database_path('data/spatial.json');
        if (! is_file($path)) {
            return [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        $bySlug = [];

        foreach ($decoded['kecamatan'] ?? [] as $item) {
            if (is_string($item['slug'] ?? null)) {
                $bySlug[$item['slug']] = $item;
            }
        }

        return $bySlug;
    }
}
