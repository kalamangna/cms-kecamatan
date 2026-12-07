<?php

namespace Tests;

use App\Models\Kecamatan;
use App\Services\TenantContext;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Schema;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (Schema::hasTable('kecamatans')) {
            $kecamatan = Kecamatan::query()->first() ?? Kecamatan::create([
                'name' => 'Sinjai Tengah',
                'slug' => 'sinjai-tengah',
                'code' => 'SJG',
                'domain' => 'sinjaitengah.sinjaikab.go.id',
                'simpeg_unit_id' => '730735',
                'simpeg_keyword' => 'Sinjai Tengah',
                'is_active' => true,
            ]);

            app(TenantContext::class)->set($kecamatan);
            Filament::setTenant($kecamatan, isQuiet: true);
        }
    }
}
