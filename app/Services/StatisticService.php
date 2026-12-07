<?php

namespace App\Services;

use App\Models\Dataset;
use App\Models\StatisticCategory;
use App\Models\StatisticData;
use App\Models\VillageDirectory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class StatisticService
{
    /**
     * Bersihkan seluruh cache statistik data.
     */
    public static function clearCache(): void
    {
        try {
            $versionKey = app(TenantContext::class)->cacheKey('statistic_data_version');
            if (Cache::has($versionKey)) {
                Cache::increment($versionKey);
            } else {
                Cache::put($versionKey, 2, 86400 * 30);
            }
        } catch (\Throwable $e) {
        }
    }

    /**
     * Ambil data statistik lengkap untuk halaman /statistik.
     */
    public function getStatisticsData(?int $selectedYear = null): array
    {
        $tenant = app(TenantContext::class);
        $version = Cache::get($tenant->cacheKey('statistic_data_version'), 1);
        $cacheKey = $tenant->cacheKey("statistic_data_v{$version}_{$selectedYear}");

        return Cache::remember($cacheKey, 3600, function () use ($selectedYear) {
            $currentYear = (int) date('Y');

            $villageDirectories = VillageDirectory::query()
                ->where('is_active', true)
                ->orderBy('order')
                ->orderBy('name')
                ->get();

            $categories = StatisticCategory::where('is_active', true)
                ->with(['indicators.data' => fn ($q) => $q->orderBy('year', 'asc')])
                ->get();

            if ($selectedYear) {
                foreach ($categories as $category) {
                    foreach ($category->indicators as $indicator) {
                        $filtered = $indicator->data->filter(
                            fn ($d) => (int) $d->year === (int) $selectedYear
                        )->values();
                        $indicator->setRelation('data', $filtered);
                    }
                }
            }

            $isEmptyDb = $categories->isEmpty() && $villageDirectories->isEmpty();

            return [
                'isEmptyDb' => $isEmptyDb,
                'categories' => $categories,
                'summaryCards' => $this->buildSummaryCards($currentYear, $villageDirectories),
                'availableYears' => $this->getAvailableYears($currentYear),
                'villageDirectories' => $villageDirectories,
                'datasets' => Dataset::latest()->take(3)->get(),
            ];
        });
    }

    /**
     * Format data untuk JSON API response.
     */
    public function formatJsonResponse(Collection $categories): array
    {
        $data = [];
        $palette = ['#6366f1', '#10b981', '#0ea5e9', '#f59e0b', '#8b5cf6', '#ec4899', '#f43f5e', '#06b6d4', '#14b8a6', '#f97316'];

        foreach ($categories as $category) {
            $indicatorsData = [];
            foreach ($category->indicators as $idx => $indicator) {
                $color = $palette[$idx % count($palette)];
                if (str_contains(strtolower($indicator->name), 'laki')) {
                    $color = '#0ea5e9';
                } elseif (str_contains(strtolower($indicator->name), 'perempuan')) {
                    $color = '#ec4899';
                }

                $indicatorsData[] = [
                    'name' => $indicator->name,
                    'unit' => $indicator->unit,
                    'color' => $color,
                    'breakdowns' => $indicator->breakdowns ?? [],
                    'data' => $indicator->data->map(fn ($d) => [
                        'year' => (int) $d->year,
                        'value' => (int) $d->value,
                        'value_male' => (int) ($d->value_male ?? $d->value),
                        'value_female' => (int) ($d->value_female ?? 0),
                    ])->toArray(),
                ];
            }

            $data[$category->slug] = [
                'name' => $category->name,
                'secondaryConfigs' => $category->secondaryConfigs ?? [],
                'years' => $category->indicators
                    ->flatMap(fn ($i) => $i->data ? $i->data->pluck('year') : collect())
                    ->unique()->sort()->values()->toArray(),
                'indicators' => $indicatorsData,
            ];
        }

        return $data;
    }

    private function getAvailableYears(int $currentYear): array
    {
        return StatisticData::distinct()
            ->pluck('year')
            ->push($currentYear)
            ->unique()
            ->sort()
            ->values()
            ->toArray();
    }

    private function buildSummaryCards(int $currentYear, Collection $villageDirectories): array
    {
        $totalPenduduk = (int) $villageDirectories->sum('population_count');
        $topWilayah = $villageDirectories->sortByDesc('population_count')->first();

        return [
            'total_wilayah' => $villageDirectories->count(),
            'total_desa' => $villageDirectories->where('type', 'desa')->count(),
            'total_kelurahan' => $villageDirectories->where('type', 'kelurahan')->count(),
            'total_penduduk' => $totalPenduduk,
            'yoy_growth' => null,
            'latest_year' => $currentYear,
            'top_wilayah' => $topWilayah?->name ?? '-',
            'top_wilayah_count' => (int) ($topWilayah?->population_count ?? 0),
        ];
    }
}
