<?php

namespace Tests\Feature;

use App\Models\Kecamatan;
use App\Models\VillageDirectory;
use Database\Seeders\KecamatanSeeder;
use Database\Seeders\VillageDirectorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VillageDirectoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            KecamatanSeeder::class,
            VillageDirectorySeeder::class,
        ]);
    }

    public function test_seeder_populates_all_80_villages_and_kelurahans(): void
    {
        $total = VillageDirectory::withoutGlobalScope('kecamatan')->count();

        $this->assertSame(80, $total);
    }

    public function test_wilayah_page_displays_only_active_tenant_villages_and_supports_type_filter(): void
    {
        $sinjaiUtara = Kecamatan::where('slug', 'sinjai-utara')->firstOrFail();

        $this->get('http://'.$sinjaiUtara->domain.'/wilayah')
            ->assertOk()
            ->assertSee('Kelurahan Bongki')
            ->assertSee('Kelurahan Biringere')
            ->assertDontSee('Desa Arabika');

        $this->get('http://'.$sinjaiUtara->domain.'/wilayah?jenis=kelurahan')
            ->assertOk()
            ->assertSee('Kelurahan Bongki');
    }
}
