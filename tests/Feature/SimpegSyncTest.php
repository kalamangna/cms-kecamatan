<?php

namespace Tests\Feature;

use App\Models\Kecamatan;
use App\Models\Official;
use App\Services\SimpegService;
use App\Services\TenantContext;
use Database\Seeders\KecamatanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SimpegSyncTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(KecamatanSeeder::class);
    }

    public function test_sync_for_kecamatan_excludes_kelurahan_staff_and_preserves_manual_data(): void
    {
        $sinjaiTengah = Kecamatan::where('slug', 'sinjai-tengah')->firstOrFail();

        $tenantContext = app(TenantContext::class);
        $tenantContext->set($sinjaiTengah);

        Official::create([
            'name' => 'Tenaga Kontrak Manual',
            'position' => 'Operator Layanan PATEN',
            'level' => 4,
            'order' => 10,
            'source' => 'manual',
        ]);

        Official::create([
            'nip' => '197501012000011099',
            'name' => 'Camat Lama',
            'position' => 'Camat',
            'rank' => 'Pembina Utama Muda, IV/c',
            'photo' => 'officials/existing-camat.webp',
            'level' => 1,
            'order' => 1,
            'source' => 'simpeg',
        ]);

        $tenantContext->reset();

        Http::fake([
            'https://apps.sinjaikab.go.id/api/pegawai/get_pegawai*' => Http::response([
                [
                    'nip' => '197501012000011099',
                    'nik' => '7307050101750099',
                    'nama' => 'Andi Camat, S.STP',
                    'jabatan_nama' => 'Camat Sinjai Tengah',
                    'jabatan_grup' => 'KANTOR KECAMATAN SINJAI TENGAH',
                    'jabatan_jenis_eselon' => 'III.a',
                    'jabatan_status_id' => 1,
                    'jabatan_id' => '99',
                    'pangkat_nama' => 'Pembina Tk. I',
                    'pangkat_golruang' => 'IV/b',
                    'npwp' => '1234567890',
                ],
                [
                    'nip' => '198202022008012001',
                    'nik' => '7307050202820001',
                    'nama' => 'Siti Sekcam, S.Sos',
                    'jabatan_nama' => 'Sekretaris Kecamatan Sinjai Tengah',
                    'jabatan_grup' => 'KANTOR KECAMATAN SINJAI TENGAH',
                    'jabatan_jenis_eselon' => 'III.b',
                    'jabatan_status_id' => 1,
                    'jabatan_id' => '100',
                    'jabatan_atasan_id' => '99',
                    'pangkat_nama' => 'Pembina',
                    'pangkat_golruang' => 'IV/a',
                ],
                [
                    'nip' => '199001012015011003',
                    'nik' => '7307050101900003',
                    'nama' => 'Budi Kasi, S.IP',
                    'jabatan_nama' => 'Kepala Seksi Pemerintahan Kecamatan Sinjai Tengah',
                    'jabatan_grup' => 'KANTOR KECAMATAN SINJAI TENGAH',
                    'jabatan_jenis_eselon' => 'IV.a',
                    'jabatan_status_id' => 1,
                    'jabatan_id' => '101',
                    'jabatan_atasan_id' => '99',
                    'pangkat_nama' => 'Penata',
                    'pangkat_golruang' => 'III/c',
                ],
                // Jabatan Plt untuk NIP yang sama tidak boleh menimpa jabatan definitif
                [
                    'nip' => '199001012015011003',
                    'nik' => '7307050101900003',
                    'nama' => 'Budi Kasi, S.IP',
                    'jabatan_nama' => 'Plt. Kepala Sub Bagian Program dan Keuangan',
                    'jabatan_grup' => 'Sub Bagian Program dan Keuangan',
                    'jabatan_jenis_eselon' => 'IV.b',
                    'jabatan_status_id' => 2,
                    'jabatan_id' => '102',
                    'jabatan_atasan_id' => '99',
                ],
                // Pegawai kelurahan harus dikecualikan
                [
                    'nip' => '198001012005011001',
                    'nik' => '7307050101800001',
                    'nama' => 'Andi Lurah, S.STP',
                    'jabatan_nama' => 'Lurah Samaenre',
                    'jabatan_grup' => 'Kelurahan samaenre',
                    'jabatan_jenis_eselon' => 'IV.a',
                    'jabatan_status_id' => 1,
                    'jabatan_id' => '200',
                    'jabatan_atasan_id' => '99',
                ],
                [
                    'nip' => '198505052010012002',
                    'nik' => '7307050505850002',
                    'nama' => 'Staf Bongki',
                    'jabatan_nama' => 'Pengadministrasi Perkantoran Bongki',
                    'jabatan_grup' => 'Bongki',
                    'jabatan_jenis_eselon' => null,
                    'jabatan_status_id' => 1,
                    'jabatan_id' => '201',
                ],
            ], 200),
        ]);

        $summary = app(SimpegService::class)->syncForKecamatan($sinjaiTengah);

        $this->assertSame(3, $summary['synced']);
        $this->assertSame(0, $summary['deactivated']);

        $tenantContext->set($sinjaiTengah);

        $camat = Official::where('nip', '197501012000011099')->firstOrFail();
        $sekcam = Official::where('nip', '198202022008012001')->firstOrFail();
        $kasi = Official::where('nip', '199001012015011003')->firstOrFail();
        $manual = Official::where('source', 'manual')->firstOrFail();

        $this->assertSame('Camat', $camat->position);
        $this->assertSame(1, $camat->level);
        $this->assertSame('Sekretaris Kecamatan', $sekcam->position);
        $this->assertSame(2, $sekcam->level);
        $this->assertSame('Kepala Seksi Pemerintahan', $kasi->position);
        $this->assertFalse($kasi->is_plt);
        $this->assertSame(3, $kasi->level);

        $simpegService = app(SimpegService::class);
        $this->assertSame('Penelaah Teknis Kebijakan', $simpegService->normalizePosition('Penelaah tehnis Kebijakan'));
        $this->assertSame('Pengolah Data dan Informasi', $simpegService->normalizePosition('Pengelolah data dan informasi'));
        $this->assertSame('Pembina Utama Muda, IV/c', $camat->rank);
        $this->assertNull($sekcam->rank);
        $this->assertSame('officials/existing-camat.webp', $camat->photo);
        $this->assertNull(DB::table('officials')->where('id', $camat->id)->value('nik'));

        $this->assertSame($camat->id, $sekcam->parent_id);
        $this->assertSame($camat->id, $kasi->parent_id);
        $this->assertSame('Operator Layanan PATEN', $manual->position);

        // Pastikan pegawai kelurahan tidak ikut tersinkron
        $this->assertNull(Official::where('nip', '198001012005011001')->first());
        $this->assertNull(Official::where('nip', '198505052010012002')->first());

        $tenantContext->reset();

        $this->get('http://sinjaitengah.sinjaikab.go.id/aparatur')
            ->assertOk()
            ->assertSee('Andi Camat, S.STP.')
            ->assertDontSee('7307050101750099');
    }

    public function test_sync_all_kecamatans_syncs_all_9_kecamatans(): void
    {
        Http::fake([
            'https://apps.sinjaikab.go.id/api/pegawai/get_pegawai*' => Http::response([], 200),
        ]);

        $results = app(SimpegService::class)->syncAllKecamatans();

        $this->assertCount(9, $results);
        Http::assertSentCount(9);
    }
}
