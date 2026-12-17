<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Gallery;
use App\Models\Official;
use App\Models\PopupInfographic;
use App\Models\Post;
use App\Models\VillageDirectory;
use App\Services\TenantContext;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        // Konsolidasi seluruh data beranda ke satu payload cache agar warm request hanya 1 query cache
        $ttl = 3600;
        $currentYear = date('Y');

        $cacheKey = app(TenantContext::class)->cacheKey("home_page_data_{$currentYear}");

        $data = Cache::remember($cacheKey, $ttl, function () {
            $allPosts = Post::with('category:id,name,slug')
                ->where('published_at', '<=', now())
                ->latest('published_at')
                ->take(4)
                ->get();

            $announcements = Announcement::where('published_at', '<=', now())
                ->latest('published_at')
                ->take(5)
                ->get();

            $upcomingAgendas = Agenda::published()
                ->whereRaw('COALESCE(end_date, start_date) >= ?', [now()->toDateString()])
                ->orderBy('start_date')
                ->orderBy('start_time')
                ->take(4)
                ->get();

            $villageHead = Official::where('level', 1)
                ->orderBy('order')
                ->first();

            $villageDirectories = VillageDirectory::query()
                ->where('is_active', true)
                ->orderBy('order')
                ->orderBy('name')
                ->get();

            $totalDesa = $villageDirectories->where('type', 'desa')->count();
            $totalKelurahan = $villageDirectories->where('type', 'kelurahan')->count();
            $totalWilayah = $villageDirectories->count();
            $totalPenduduk = (int) $villageDirectories->sum('population_count');

            $galleries = Gallery::latest()->take(8)->get();

            $popups = PopupInfographic::where('is_active', true)
                ->orderBy('sort_order', 'asc')
                ->get(['image', 'title'])
                ->toArray();

            return [
                'featuredPost' => $allPosts->first(),
                'recentPosts' => $allPosts->skip(1)->values(),
                'announcements' => $announcements,
                'upcomingAgendas' => $upcomingAgendas,
                'villageHead' => $villageHead,
                'villageDirectories' => $villageDirectories,
                'totalWilayah' => $totalWilayah,
                'totalDesa' => $totalDesa,
                'totalKelurahan' => $totalKelurahan,
                'totalPenduduk' => $totalPenduduk,
                'galleries' => $galleries,
                'popups' => $popups,
            ];
        });

        return view('home', $data);
    }
}
