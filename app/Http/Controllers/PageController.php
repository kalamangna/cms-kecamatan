<?php

namespace App\Http\Controllers;

use App\Models\KecamatanPotential;
use App\Models\Service;
use App\Models\VillageDirectory;
use App\Services\TenantContext;
use App\Support\FaqData;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;

class PageController extends Controller
{
    public function profil()
    {
        $tenant = app(TenantContext::class);

        $villageDirectories = Cache::remember($tenant->cacheKey('profil_village_directories_list'), 3600, function () {
            return VillageDirectory::query()
                ->where('is_active', true)
                ->orderBy('order')
                ->orderBy('name')
                ->get();
        });

        $totalWilayah = $villageDirectories->count();
        $totalDesa = $villageDirectories->where('type', 'desa')->count();
        $totalKelurahan = $villageDirectories->where('type', 'kelurahan')->count();
        $totalPenduduk = (int) $villageDirectories->sum('population_count');

        return view('pages.profil', compact('villageDirectories', 'totalWilayah', 'totalDesa', 'totalKelurahan', 'totalPenduduk'));
    }

    public function layanan()
    {
        $tenant = app(TenantContext::class);

        $services = Cache::remember($tenant->cacheKey('services_list'), 3600, function () {
            return Service::with('requirementItems')->active()->ordered()->get();
        });

        return view('pages.layanan', compact('services'));
    }

    public function kontak()
    {
        return view('pages.kontak');
    }

    public function privacyPolicy()
    {
        return view('pages.kebijakan_privasi');
    }

    public function faq()
    {
        $siteSettings = View::shared('site_settings', []);
        $faqs = FaqData::all(is_array($siteSettings) ? $siteSettings : []);

        return view('pages.faq', compact('faqs'));
    }

    public function sitemap()
    {
        return view('pages.peta_situs');
    }

    public function ppid()
    {
        return view('pages.ppid');
    }

    public function potensi()
    {
        $tenant = app(TenantContext::class);

        $potentials = Cache::remember($tenant->cacheKey('potentials_list'), 3600, function () {
            return KecamatanPotential::where('is_active', true)->latest()->get();
        });

        return view('pages.potensi', compact('potentials'));
    }
}
