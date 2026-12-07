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

        $previousTenant = $tenantContext->get();

        try {
            foreach ($targets as $kecamatan) {
                $tenantContext->set($kecamatan);

                $defaultCode = $kecamatan->code
                    ?: strtoupper(substr((string) preg_replace('/[^a-zA-Z]/', '', $kecamatan->slug), 0, 3));

                $settings = [
                    'village_name' => $kecamatan->name,
                    'district_name' => $kecamatan->name,
                    'regency_name' => 'Kabupaten Sinjai',
                    'province_name' => 'Sulawesi Selatan',
                    'village_area_unit' => 'Km²',
                    'primary_color' => '#6366f1',
                    'tte_village_code' => $defaultCode,
                    'tte_letter_number_format' => LetterNumberService::DEFAULT_FORMAT,
                ];

                foreach ($settings as $key => $value) {
                    Setting::firstOrCreate(
                        ['kecamatan_id' => $kecamatan->id, 'key' => $key],
                        ['value' => $value]
                    );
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
}
