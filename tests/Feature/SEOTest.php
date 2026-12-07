<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class SEOTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_xml_is_accessible(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $this->assertStringContainsString('text/xml', $response->headers->get('Content-Type'));
        $response->assertSee('<urlset', false);
    }

    public function test_robots_txt_is_accessible(): void
    {
        $response = $this->get('/robots.txt');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->assertSee('User-agent: *');
        $response->assertSee('Sitemap:');
    }

    public function test_homepage_has_meta_tags(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('<title>Pemerintah Kecamatan</title>', false);
        $response->assertSee('<meta name="description" content="Portal Informasi dan Layanan Digital Pemerintah Kecamatan.">', false);
        $response->assertSee('<meta property="og:title" content="Pemerintah Kecamatan">', false);
        $response->assertDontSee('&amp;amp;', false);
        $response->assertDontSee('Kecamatan  |', false);
        $response->assertDontSee('Kec. ,', false);
    }

    public function test_homepage_meta_tags_normalize_region_names_when_settings_configured(): void
    {
        Setting::updateOrCreate(['key' => 'village_name'], ['value' => 'Alenangka']);
        Setting::updateOrCreate(['key' => 'district_name'], ['value' => 'Sinjai Selatan']);
        Setting::updateOrCreate(['key' => 'regency_name'], ['value' => 'Kabupaten Sinjai']);
        Setting::updateOrCreate(['key' => 'province_name'], ['value' => 'Sulawesi Selatan']);
        View::share('site_settings', Setting::pluck('value', 'key')->toArray());

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('<title>Kecamatan Alenangka | Kabupaten Sinjai</title>', false);
        $response->assertSee('<meta name="description" content="Portal Informasi dan Layanan Digital Kecamatan Alenangka, Kabupaten Sinjai, Provinsi Sulawesi Selatan.">', false);
        $response->assertDontSee('Kabupaten Kabupaten', false);
    }

    public function test_secondary_public_pages_normalize_village_title_and_description(): void
    {
        $emptyResponse = $this->get('/profil');
        $emptyResponse->assertStatus(200);
        $emptyResponse->assertSee('<title>Profil Kecamatan | Pemerintah Kecamatan</title>', false);
        $emptyResponse->assertDontSee('| Kelurahan</title>', false);
        $emptyResponse->assertDontSee('pemerintahan Pemerintah', false);
        $emptyResponse->assertDontSee('Pemerintah Kecamatan .', false);

        Setting::updateOrCreate(['key' => 'village_name'], ['value' => 'Kecamatan Alenangka']);
        View::share('site_settings', Setting::pluck('value', 'key')->toArray());

        $filledResponse = $this->get('/profil');
        $filledResponse->assertStatus(200);
        $filledResponse->assertSee('<title>Profil Kecamatan | Kecamatan Alenangka</title>', false);
        $filledResponse->assertSee('<meta name="description" content="Profil lengkap sejarah pembentukan, letak geografis, visi dan misi Kecamatan Alenangka.">', false);
        $filledResponse->assertSee('<meta property="og:title" content="Profil Kecamatan | Kecamatan Alenangka">', false);
    }
}
