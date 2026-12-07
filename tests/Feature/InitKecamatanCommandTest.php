<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Kecamatan;
use App\Models\Service;
use App\Models\Setting;
use App\Services\TenantContext;
use Database\Seeders\KecamatanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InitKecamatanCommandTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(KecamatanSeeder::class);
    }

    public function test_init_single_kecamatan_isolates_settings_categories_and_services(): void
    {
        $this->artisan('kecamatan:init', ['slug' => 'sinjai-utara'])
            ->assertSuccessful();

        $sinjaiUtara = Kecamatan::where('slug', 'sinjai-utara')->firstOrFail();
        $sinjaiTengah = Kecamatan::where('slug', 'sinjai-tengah')->firstOrFail();
        $tenantContext = app(TenantContext::class);

        $tenantContext->set($sinjaiUtara);
        $this->assertSame('Sinjai Utara', Setting::where('key', 'village_name')->value('value'));
        $this->assertSame('Sinjai Utara', Setting::where('key', 'district_name')->value('value'));
        $this->assertSame('#6366f1', Setting::where('key', 'primary_color')->value('value'));
        $this->assertSame(2, Category::count());
        $this->assertSame(16, Service::count());

        $tenantContext->set($sinjaiTengah);
        $this->assertNull(Setting::where('key', 'village_name')->value('value'));
        $this->assertSame(0, Category::count());
        $this->assertSame(0, Service::count());

        $tenantContext->reset();
    }

    public function test_init_all_provisions_all_9_kecamatans_idempotently(): void
    {
        $this->artisan('kecamatan:init', ['--all' => true])
            ->assertSuccessful();

        $this->artisan('kecamatan:init', ['--all' => true])
            ->assertSuccessful();

        $this->assertSame(9 * 16, Service::withoutGlobalScope('kecamatan')->whereNotNull('kecamatan_id')->count());
        $this->assertSame(9 * 2, Category::withoutGlobalScope('kecamatan')->whereNotNull('kecamatan_id')->count());
    }
}
