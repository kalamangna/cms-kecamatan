<?php

namespace Tests\Feature;

use App\Models\StatisticCategory;
use App\Models\StatisticData;
use App\Models\StatisticIndicator;
use App\Models\VillageDirectory;
use App\Services\StatisticService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatisticDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_statistic_dashboard_page_is_accessible(): void
    {
        $response = $this->get('/statistik');

        $response->assertStatus(200);
        $response->assertSee('Statistik');
        $response->assertSee('Kecamatan');
    }

    public function test_statistic_service_aggregates_village_directories_and_indicator_data_accurately(): void
    {
        VillageDirectory::create([
            'name' => 'Bongki',
            'type' => 'kelurahan',
            'population_count' => 8500,
            'is_active' => true,
        ]);
        VillageDirectory::create([
            'name' => 'Arabika',
            'type' => 'desa',
            'population_count' => 3200,
            'is_active' => true,
        ]);

        $category = StatisticCategory::create([
            'name' => 'Pendidikan',
            'slug' => 'pendidikan',
            'is_active' => true,
        ]);

        $indicator = StatisticIndicator::create([
            'statistic_category_id' => $category->id,
            'name' => 'Lulusan SMA',
            'unit' => 'Jiwa',
        ]);

        StatisticData::create([
            'statistic_indicator_id' => $indicator->id,
            'year' => (int) date('Y'),
            'value' => 1250,
            'value_male' => 600,
            'value_female' => 650,
        ]);

        StatisticService::clearCache();
        $result = app(StatisticService::class)->getStatisticsData(null);

        $this->assertSame(2, $result['summaryCards']['total_wilayah']);
        $this->assertSame(1, $result['summaryCards']['total_desa']);
        $this->assertSame(1, $result['summaryCards']['total_kelurahan']);
        $this->assertSame(11700, $result['summaryCards']['total_penduduk']);
        $this->assertSame('Bongki', $result['summaryCards']['top_wilayah']);
        $this->assertSame(8500, $result['summaryCards']['top_wilayah_count']);

        $loadedCategory = $result['categories']->firstWhere('slug', 'pendidikan');
        $this->assertNotNull($loadedCategory);
        $this->assertSame(1250, (int) $loadedCategory->indicators->first()->data->first()->value);
    }
}
