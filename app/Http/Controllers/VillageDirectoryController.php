<?php

namespace App\Http\Controllers;

use App\Models\VillageDirectory;
use App\Services\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class VillageDirectoryController extends Controller
{
    public function index(Request $request)
    {
        $cacheKey = app(TenantContext::class)->cacheKey('village_directories_list');

        $villages = Cache::remember($cacheKey, 1800, function () {
            return VillageDirectory::query()
                ->where('is_active', true)
                ->orderBy('order')
                ->orderBy('name')
                ->get();
        });

        $type = $request->query('jenis');
        if (in_array($type, ['desa', 'kelurahan'], true)) {
            $villages = $villages->where('type', $type)->values();
        }

        $totalDesa = $villages->where('type', 'desa')->count();
        $totalKelurahan = $villages->where('type', 'kelurahan')->count();

        return view('villages.index', compact('villages', 'type', 'totalDesa', 'totalKelurahan'));
    }
}
