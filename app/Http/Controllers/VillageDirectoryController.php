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

        $allVillages = Cache::remember($cacheKey, 1800, function () {
            return VillageDirectory::query()
                ->where('is_active', true)
                ->orderBy('order')
                ->orderBy('name')
                ->get();
        });

        $totalDesa = $allVillages->where('type', 'desa')->count();
        $totalKelurahan = $allVillages->where('type', 'kelurahan')->count();

        $type = $request->query('jenis');
        $villages = in_array($type, ['desa', 'kelurahan'], true)
            ? $allVillages->where('type', $type)->values()
            : $allVillages;

        return view('villages.index', compact('villages', 'type', 'totalDesa', 'totalKelurahan'));
    }
}
