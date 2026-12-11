<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Kecamatan;
use App\Models\KecamatanPotential;
use App\Models\Post;
use App\Models\Service;
use App\Services\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GlobalSearchAndComplianceTest extends TestCase
{
    use RefreshDatabase;

    public function test_global_search_page_renders_and_finds_posts_and_services(): void
    {
        $kecamatan = Kecamatan::create([
            'name' => 'Sinjai Utara',
            'slug' => 'sinjai-utara',
            'code' => 'SUT',
            'domain' => 'sinjaiutara.sinjaikab.go.id',
            'is_active' => true,
        ]);
        app(TenantContext::class)->set($kecamatan);

        $category = Category::create(['name' => 'Berita Kecamatan', 'slug' => 'berita-kecamatan']);

        Post::create([
            'category_id' => $category->id,
            'title' => 'Pelatihan Pengelolaan Wisata Mangrove',
            'slug' => 'pelatihan-pengelolaan-wisata-mangrove',
            'content' => 'Kegiatan pelatihan masyarakat pesisir.',
            'published_at' => now()->subDay(),
        ]);

        Service::create([
            'title' => 'Rekomendasi Izin Usaha',
            'slug' => 'rekomendasi-izin-usaha',
            'category' => 'Ekonomi dan Sosial',
            'estimated_time' => '1 hari kerja',
            'description' => 'Layanan penerbitan rekomendasi izin usaha.',
            'requirements' => 'KTP dan Pengantar Kelurahan',
            'is_active' => true,
        ]);

        $this->get('http://sinjaiutara.sinjaikab.go.id/cari')
            ->assertOk()
            ->assertSee('Cari');

        $this->get('http://sinjaiutara.sinjaikab.go.id/cari?q=Mangrove')
            ->assertOk()
            ->assertSee('Pelatihan Pengelolaan Wisata Mangrove');

        $this->get('http://sinjaiutara.sinjaikab.go.id/cari?q=Usaha')
            ->assertOk()
            ->assertSee('Rekomendasi Izin Usaha');
    }

    public function test_homepage_displays_sinergi_program_links_and_layanan_displays_free_notice(): void
    {
        $kecamatan = Kecamatan::create([
            'name' => 'Sinjai Utara',
            'slug' => 'sinjai-utara',
            'code' => 'SUT',
            'domain' => 'sinjaiutara.sinjaikab.go.id',
            'is_active' => true,
        ]);
        app(TenantContext::class)->set($kecamatan);

        Service::create([
            'title' => 'Legalisasi Surat Keterangan',
            'slug' => 'legalisasi-surat-keterangan',
            'category' => 'Kependudukan',
            'estimated_time' => '30 menit',
            'description' => 'Layanan legalisasi surat warga.',
            'requirements' => 'KTP dan Surat Pengantar',
            'is_active' => true,
        ]);

        $this->get('http://sinjaiutara.sinjaikab.go.id/')
            ->assertOk()
            ->assertDontSee('Integrasi Layanan')
            ->assertDontSee('Cek DPT Online');

        $this->get('http://sinjaiutara.sinjaikab.go.id/layanan')
            ->assertOk()
            ->assertSee('Seluruh layanan administrasi kecamatan tidak dipungut biaya.')
            ->assertSee('Waktu Penyelesaian Layanan')
            ->assertSee('30 menit')
            ->assertSee('Gratis');
    }

    public function test_potensi_page_renders_standardized_categories(): void
    {
        $kecamatan = Kecamatan::create([
            'name' => 'Sinjai Utara',
            'slug' => 'sinjai-utara',
            'code' => 'SUT',
            'domain' => 'sinjaiutara.sinjaikab.go.id',
            'is_active' => true,
        ]);
        app(TenantContext::class)->set($kecamatan);

        KecamatanPotential::create([
            'title' => 'Tambak Udang Vaname',
            'category' => 'Perikanan & Kelautan',
            'description' => 'Budidaya udang vaname pesisir.',
            'is_active' => true,
        ]);

        KecamatanPotential::create([
            'title' => 'Produksi Gula Aren',
            'category' => 'UMKM & Ekonomi Kreatif',
            'description' => 'Olahan gula aren khas kecamatan.',
            'is_active' => true,
        ]);

        $this->get('http://sinjaiutara.sinjaikab.go.id/potensi')
            ->assertOk()
            ->assertSee('Perikanan & Kelautan')
            ->assertSee('UMKM & Ekonomi Kreatif');
    }

    public function test_faq_page_renders_with_schema_and_is_searchable(): void
    {
        $kecamatan = Kecamatan::firstOrCreate(
            ['domain' => 'sinjaiutara.sinjaikab.go.id'],
            [
                'name' => 'Sinjai Utara',
                'slug' => 'sinjai-utara',
                'is_active' => true,
            ]
        );
        app(TenantContext::class)->set($kecamatan);

        $this->get('http://sinjaiutara.sinjaikab.go.id/faq')
            ->assertOk()
            ->assertSee('Tanya')
            ->assertSee('FAQPage')
            ->assertSee('Layanan Administrasi');

        $this->get('http://sinjaiutara.sinjaikab.go.id/cari?q=tiket')
            ->assertOk()
            ->assertSee('Tanya Jawab')
            ->assertSee('Bagaimana cara melacak status permohonan layanan yang sudah dikirim?');
    }

    public function test_peta_situs_and_rss_feed_render_properly(): void
    {
        $kecamatan = Kecamatan::firstOrCreate(
            ['domain' => 'sinjaiutara.sinjaikab.go.id'],
            [
                'name' => 'Sinjai Utara',
                'slug' => 'sinjai-utara',
                'is_active' => true,
            ]
        );
        app(TenantContext::class)->set($kecamatan);

        $category = Category::create(['name' => 'Berita Kecamatan', 'slug' => 'berita-kecamatan']);

        Post::create([
            'category_id' => $category->id,
            'title' => 'Rapat Koordinasi Kecamatan',
            'slug' => 'rapat-koordinasi-kecamatan',
            'content' => 'Kegiatan rapat koordinasi tingkat kecamatan.',
            'published_at' => now()->subHour(),
        ]);

        $this->get('http://sinjaiutara.sinjaikab.go.id/peta-situs')
            ->assertOk()
            ->assertSee('Peta')
            ->assertSee('Layanan Mandiri')
            ->assertSee('Tanya Jawab');

        $this->get('http://sinjaiutara.sinjaikab.go.id/feed')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8')
            ->assertSee('<rss version="2.0"', false)
            ->assertSee('Rapat Koordinasi Kecamatan');

        $this->get('http://sinjaiutara.sinjaikab.go.id/ppid')
            ->assertOk()
            ->assertSee('PPID')
            ->assertSee('Informasi Berkala')
            ->assertSee('Informasi Serta-Merta')
            ->assertSee('Informasi Setiap Saat')
            ->assertSee('Informasi yang Dikecualikan');
    }
}
