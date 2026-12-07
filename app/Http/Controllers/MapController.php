<?php

namespace App\Http\Controllers;

use App\Models\PublicFacility;
use App\Models\VillageDirectory;
use App\Services\TenantContext;
use Illuminate\Support\Facades\Cache;

class MapController extends Controller
{
    public function index()
    {
        $tenant = app(TenantContext::class);

        $villageDirectories = Cache::remember($tenant->cacheKey('village_directories_list'), 3600, function () {
            return VillageDirectory::query()
                ->where('is_active', true)
                ->orderBy('order')
                ->orderBy('name')
                ->get();
        });

        $facilities = Cache::remember($tenant->cacheKey('map_facilities'), 3600, function () {
            return PublicFacility::all();
        });

        return view('pages.peta', compact('villageDirectories', 'facilities'));
    }
}
