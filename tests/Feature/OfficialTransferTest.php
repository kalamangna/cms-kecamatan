<?php

namespace Tests\Feature;

use App\Models\Kecamatan;
use App\Models\Official;
use App\Models\VillageDirectory;
use App\Services\OfficialTransferService;
use App\Services\SimpegService;
use Database\Seeders\KecamatanSeeder;
use Database\Seeders\VillageDirectorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OfficialTransferTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            KecamatanSeeder::class,
            VillageDirectorySeeder::class,
        ]);
        config(['services.monitoring.token' => 'secret-transfer-token']);
    }

    public function test_transfer_move_between_kelurahans_and_return_to_kecamatan(): void
    {
        $sinjaiTengah = Kecamatan::where('slug', 'sinjai-tengah')->firstOrFail();
        $sinjaiUtara = Kecamatan::where('slug', 'sinjai-utara')->firstOrFail();

        $samaenre = VillageDirectory::withoutGlobalScope('kecamatan')
            ->where('kecamatan_id', $sinjaiTengah->id)
            ->where('type', 'kelurahan')
            ->firstOrFail();

        $bongki = VillageDirectory::withoutGlobalScope('kecamatan')
            ->where('kecamatan_id', $sinjaiUtara->id)
            ->where('type', 'kelurahan')
            ->where('name', 'Bongki')
            ->firstOrFail();

        $official = Official::create([
            'kecamatan_id' => $sinjaiTengah->id,
            'nip' => '199601152025212089',
            'name' => 'NURCAHAYA, S.Pd.',
            'position' => 'Penata Layanan Operasional',
            'level' => 4,
            'order' => 1,
            'source' => 'simpeg',
        ]);

        Http::fake([
            'https://samaenre.sinjaikab.go.id/api/v1/internal/officials/transfer' => Http::response(['status' => 'success'], 200),
            'https://samaenre.sinjaikab.go.id/api/v1/internal/officials/revoke' => Http::response(['status' => 'success'], 200),
            'https://bongki.sinjaikab.go.id/api/v1/internal/officials/transfer' => Http::response(['status' => 'success'], 200),
            'https://bongki.sinjaikab.go.id/api/v1/internal/officials/revoke' => Http::response(['status' => 'success'], 200),
            'https://apps.sinjaikab.go.id/api/pegawai/get_pegawai*' => Http::response([
                [
                    'nip' => '199601152025212089',
                    'nama' => 'NURCAHAYA, S.Pd.',
                    'jabatan_nama' => 'PENATA LAYANAN OPERASIONAL',
                    'jabatan_grup' => 'KANTOR KECAMATAN SINJAI TENGAH',
                    'jabatan_status_id' => 1,
                ],
            ], 200),
        ]);

        $service = app(OfficialTransferService::class);

        // 1. Pindahkan ke Kelurahan Samaenre
        $service->transferToKelurahan($official, $samaenre);
        $this->assertSoftDeleted('officials', ['id' => $official->id]);
        $transferred = $service->getTransferredNips($sinjaiTengah->id);
        $this->assertArrayHasKey('199601152025212089', $transferred);
        $this->assertSame('Samaenre', $transferred['199601152025212089']['kelurahan_name']);

        // Sinkron ulang SIMPEG harus melewati NIP yang sedang dipindahkan
        $syncSummary = app(SimpegService::class)->syncForKecamatan($sinjaiTengah);
        $this->assertSame(0, $syncSummary['synced']);
        $this->assertSoftDeleted('officials', ['id' => $official->id]);

        // 2. Pindahkan ke Kelurahan lain (Bongki)
        $service->moveBetweenKelurahans($sinjaiTengah->id, '199601152025212089', $bongki);
        $moved = $service->getTransferredNips($sinjaiTengah->id);
        $this->assertSame('Bongki', $moved['199601152025212089']['kelurahan_name']);

        // 3. Kembalikan ke Kecamatan
        $service->returnToKecamatan($sinjaiTengah->id, '199601152025212089');
        $this->assertSame([], $service->getTransferredNips($sinjaiTengah->id));
        $this->assertNotSoftDeleted('officials', ['id' => $official->id]);
    }
}
