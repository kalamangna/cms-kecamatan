@extends('layouts.app')

@php
    $hasDesa = $villageDirectories->where('type', 'desa')->isNotEmpty();
    $hasKelurahan = $villageDirectories->where('type', 'kelurahan')->isNotEmpty();
    $directoryLabel = match (true) {
        $hasDesa && ! $hasKelurahan => 'Desa',
        ! $hasDesa && $hasKelurahan => 'Kelurahan',
        default => 'Desa dan Kelurahan',
    };
    $directoryNoun = match (true) {
        $hasDesa && ! $hasKelurahan => 'desa',
        ! $hasDesa && $hasKelurahan => 'kelurahan',
        default => 'desa dan kelurahan',
    };
    $directoryPrompt = match (true) {
        $hasDesa && ! $hasKelurahan => 'desa',
        ! $hasDesa && $hasKelurahan => 'kelurahan',
        default => 'desa atau kelurahan',
    };
@endphp

@section('title', 'Peta Spasial | Kecamatan ' . ($site_settings['village_name'] ?? ''))
@section('meta_description', 'Peta interaktif batas wilayah ' . $directoryNoun . ' di Kecamatan ' . ($site_settings['village_name'] ?? '') . '.')
@section('meta_image', asset('img/meta.webp'))

@section('content')

{{-- ===================== HERO ===================== --}}
<x-page-header
    breadcrumb="Peta Spasial"
    title="Peta"
    highlight="Spasial"
    :description="'Peta interaktif batas wilayah ' . $directoryNoun . ' di Kecamatan ' . ($site_settings['village_name'] ?? '') . '.'"
/>

{{-- ===================== MAP SECTION ===================== --}}
<div class="bg-slate-50 dark:bg-slate-950 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 xl:gap-8">

            {{-- Map View (Main Area) --}}
            <div class="lg:col-span-7 xl:col-span-8 flex flex-col gap-6">
                <div class="bg-white dark:bg-slate-900 rounded-3xl p-2 border border-slate-200/80 dark:border-slate-700 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 relative overflow-hidden h-[360px] sm:h-[420px] md:h-[460px] lg:h-[min(600px,calc(100vh-8rem))] min-h-[320px] z-0">
                    <div id="spatialMap" class="w-full h-full rounded-2xl absolute inset-0 z-0"></div>
                </div>
            </div>

            {{-- Sidebar (Wilayah List & Detail Card) --}}
            <div class="lg:col-span-5 xl:col-span-4 grid grid-cols-1 md:grid-cols-2 lg:flex lg:flex-col gap-6 md:items-start lg:items-stretch">

                {{-- Daftar Desa dan Kelurahan --}}
                <div class="w-full bg-white dark:bg-slate-900 rounded-3xl p-4 sm:p-5 xl:p-6 border border-slate-200/80 dark:border-slate-700 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 flex flex-col gap-4">
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100 dark:border-slate-800">
                        <h2 class="text-sm font-heading font-extrabold text-slate-900 dark:text-slate-100 flex items-center gap-2">
                            <i class="fa-solid fa-map-location-dot text-primary-600 dark:text-primary-400"></i>
                            <span>{{ $directoryLabel }}</span>
                        </h2>
                        <span class="text-xs font-bold text-slate-400 dark:text-slate-500 tabular-nums">{{ $villageDirectories->count() }}</span>
                    </div>

                    <div class="space-y-1.5 max-h-[300px] overflow-y-auto pr-1">
                        @forelse($villageDirectories as $village)
                            <div id="btn-village-{{ $village->id }}"
                                 class="w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-2xl border border-slate-200/80 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-950/50 transition-all duration-200">
                                <button type="button"
                                        onclick="focusVillageDirectory({{ $village->id }})"
                                        class="flex-1 min-w-0 flex items-center gap-2 text-left font-bold text-sm text-slate-800 dark:text-slate-200 hover:text-primary-700 dark:hover:text-primary-400 min-h-10 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 rounded-lg">
                                    <span class="w-2.5 h-2.5 rounded-full flex-shrink-0 {{ filled($village->geojson) ? 'bg-primary-600' : 'bg-slate-300 dark:bg-slate-600' }}"></span>
                                    <span class="truncate">{{ ucfirst($village->type) }} {{ $village->name }}</span>
                                </button>
                                @if(filled($village->website_url))
                                    <a href="{{ $village->website_url }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-primary-700 dark:text-primary-400 hover:underline flex-shrink-0 px-2 py-1">
                                        Portal
                                    </a>
                                @endif
                            </div>
                        @empty
                            <x-empty-state
                                icon="fa-solid fa-map-pin"
                                title="Data Wilayah Belum Tersedia"
                                :compact="true"
                            />
                        @endforelse
                    </div>
                </div>

                {{-- Detail Information Card --}}
                @if($villageDirectories->isNotEmpty())
                <div id="villageInfoCard" class="w-full bg-white dark:bg-slate-900 rounded-3xl p-5 border border-slate-200/80 dark:border-slate-700 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 flex flex-col gap-4 transition-all duration-300 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-2 h-full bg-slate-300" id="infoCardBorder"></div>

                    <div class="pl-2">
                        <span class="inline-flex items-center gap-1.5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 rounded-full px-2.5 py-0.5 text-[9px] font-black uppercase tracking-wider mb-1.5" id="infoBadge">
                            <i class="fa-solid fa-map-pin"></i> Info
                        </span>
                        <h4 class="text-base font-heading font-extrabold text-slate-900 dark:text-slate-100 leading-tight" id="infoTitle">Detail Wilayah</h4>
                        <p class="text-slate-400 dark:text-slate-500 text-xs font-medium mt-0.5" id="infoSubtitle">Pilih {{ $directoryPrompt }} untuk melihat detail.</p>
                    </div>

                    <div id="infoStatsGrid" class="hidden grid grid-cols-1 gap-3 pl-2"></div>
                </div>
                @endif

            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
{{-- Leaflet JS & CSS --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<style>
    html.dark .leaflet-tile {
        filter: invert(100%) hue-rotate(180deg) brightness(95%) contrast(90%);
    }
    html.dark .leaflet-popup-content-wrapper,
    html.dark .leaflet-popup-tip {
        background-color: #0f172a;
        color: #f1f5f9;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5), 0 4px 6px -2px rgba(0, 0, 0, 0.25);
    }
    html.dark .leaflet-popup-close-button {
        color: #94a3b8 !important;
    }
    html.dark .leaflet-popup-close-button:hover {
        color: #f8fafc !important;
    }
</style>

<script>
    let map;
    const villageDirectoryData = @json($villageDirectories);
    const villageLayers = {};
    const villageColors = ['#4f46e5', '#0284c7', '#059669', '#d97706', '#dc2626', '#7c3aed', '#0d9488', '#db2777', '#2563eb'];

    document.addEventListener('DOMContentLoaded', function () {
        const centerLat = {{ $site_settings['village_latitude'] ?? '-5.23' }};
        const centerLng = {{ $site_settings['village_longitude'] ?? '120.21' }};

        map = L.map('spatialMap', { scrollWheelZoom: false }).setView([centerLat, centerLng], 12);

        map.on('click', function () {
            map.scrollWheelZoom.enable();
        });
        map.on('mouseout', function () {
            map.scrollWheelZoom.disable();
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        const villageLayerGroup = L.featureGroup().addTo(map);

        villageDirectoryData.forEach((village, idx) => {
            const color = villageColors[idx % villageColors.length];
            village._color = color;
            if (!village.geojson) return;

            try {
                const geoJsonObj = typeof village.geojson === 'string' ? JSON.parse(village.geojson) : village.geojson;
                const label = `${village.type === 'kelurahan' ? 'Kelurahan' : 'Desa'} ${village.name}`;
                const layer = L.geoJSON(geoJsonObj, {
                    style: {
                        color: color,
                        weight: 2,
                        opacity: 0.9,
                        fillColor: color,
                        fillOpacity: 0.22
                    }
                })
                .bindTooltip(label, {
                    sticky: true,
                    direction: 'top',
                    className: 'font-sans text-xs font-bold'
                })
                .bindPopup(`
                    <div class="p-2 text-slate-800 dark:text-slate-200 font-sans min-w-44 space-y-1">
                        <h5 class="font-heading font-black text-sm text-slate-900 dark:text-slate-100">${label}</h5>
                        <p class="text-xs text-slate-500 dark:text-slate-400">${village.type === 'kelurahan' ? 'Lurah' : 'Kepala Desa'}: <span class="font-semibold text-slate-700 dark:text-slate-200">${village.head_name || '-'}</span></p>
                        ${village.area_sq_km ? `<p class="text-xs text-slate-500 dark:text-slate-400">Luas: <span class="font-semibold text-slate-700 dark:text-slate-200">${Number(village.area_sq_km).toLocaleString('id-ID')} Km²</span></p>` : ''}
                        ${village.population_count ? `<p class="text-xs text-slate-500 dark:text-slate-400">Penduduk: <span class="font-semibold text-slate-700 dark:text-slate-200">${Number(village.population_count).toLocaleString('id-ID')} Jiwa</span></p>` : ''}
                        ${village.website_url ? `<a href="${village.website_url}" target="_blank" rel="noopener noreferrer" class="inline-block pt-1 text-xs font-bold text-primary-600 dark:text-primary-400 hover:underline">Buka Portal</a>` : ''}
                    </div>
                `);

                layer.on('mouseover', function () {
                    layer.setStyle({ weight: 3, fillOpacity: 0.38 });
                });

                layer.on('mouseout', function () {
                    layer.setStyle({ weight: 2, fillOpacity: 0.22 });
                });

                layer.on('click', function () {
                    map.fitBounds(layer.getBounds(), { padding: [24, 24], maxZoom: 15 });
                    highlightVillageInfo(village);
                });

                villageLayers[village.id] = layer;
                villageLayerGroup.addLayer(layer);
            } catch (e) {
                console.error(`Failed to parse GeoJSON for ${village.name}:`, e);
            }
        });

        if (villageLayerGroup.getLayers().length > 0) {
            map.fitBounds(villageLayerGroup.getBounds(), { padding: [30, 30] });

            const resetControl = L.control({ position: 'topleft' });
            resetControl.onAdd = function () {
                const container = L.DomUtil.create('div', 'leaflet-bar leaflet-control');
                const link = L.DomUtil.create('a', '', container);
                link.href = '#';
                link.title = 'Reset Zoom';
                link.setAttribute('aria-label', 'Reset zoom peta');
                link.innerHTML = '<i class="fa-solid fa-expand text-xs"></i>';
                link.style.display = 'flex';
                link.style.alignItems = 'center';
                link.style.justifyContent = 'center';
                L.DomEvent.on(link, 'click', function (e) {
                    L.DomEvent.preventDefault(e);
                    map.closePopup();
                    map.fitBounds(villageLayerGroup.getBounds(), { padding: [30, 30] });
                });
                return container;
            };
            resetControl.addTo(map);
        }
    });

    function highlightVillageInfo(village) {
        const borderEl = document.getElementById('infoCardBorder');
        const badgeEl = document.getElementById('infoBadge');
        const titleEl = document.getElementById('infoTitle');
        const subtitleEl = document.getElementById('infoSubtitle');
        const statsEl = document.getElementById('infoStatsGrid');

        const color = village._color || '#4f46e5';
        const label = `${village.type === 'kelurahan' ? 'Kelurahan' : 'Desa'} ${village.name}`;

        borderEl.style.backgroundColor = color;
        badgeEl.style.backgroundColor = color + '15';
        badgeEl.style.color = color;
        badgeEl.innerHTML = `<i class="fa-solid fa-map-location-dot"></i> ${village.type === 'kelurahan' ? 'Kelurahan' : 'Desa'}`;

        titleEl.textContent = label;
        subtitleEl.classList.add('hidden');

        statsEl.innerHTML = `
            <div class="bg-slate-50 dark:bg-slate-950 rounded-2xl p-3 border border-slate-100/50 dark:border-slate-800">
                <p class="text-[9px] font-black uppercase tracking-widest text-slate-400 mb-0.5">${village.type === 'kelurahan' ? 'Lurah' : 'Kepala Desa'}</p>
                <p class="text-slate-800 dark:text-slate-200 font-bold text-sm">${village.head_name || '-'}</p>
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div class="bg-slate-50 dark:bg-slate-950 rounded-2xl p-3 border border-slate-100/50 dark:border-slate-800">
                    <p class="text-[9px] font-black uppercase tracking-widest text-slate-400 mb-0.5">Luas Wilayah</p>
                    <p class="text-slate-950 dark:text-slate-100 font-heading font-black text-lg leading-none mt-1">${village.area_sq_km ? Number(village.area_sq_km).toLocaleString('id-ID') : '-'} <span class="text-slate-400 text-[10px] font-medium">Km²</span></p>
                </div>
                <div class="bg-slate-50 dark:bg-slate-950 rounded-2xl p-3 border border-slate-100/50 dark:border-slate-800">
                    <p class="text-[9px] font-black uppercase tracking-widest text-slate-400 mb-0.5">Penduduk</p>
                    <p class="text-slate-950 dark:text-slate-100 font-heading font-black text-lg leading-none mt-1">${village.population_count ? Number(village.population_count).toLocaleString('id-ID') : '-'} <span class="text-slate-400 text-[10px] font-medium">Jiwa</span></p>
                </div>
            </div>
        `;

        statsEl.classList.remove('hidden');

        document.querySelectorAll('[id^="btn-village-"]').forEach(btn => {
            btn.classList.remove('border-primary-500', 'bg-primary-50/30', 'dark:border-primary-500/80', 'dark:bg-primary-950/40');
        });
        const currentVillageBtn = document.getElementById(`btn-village-${village.id}`);
        if (currentVillageBtn) {
            currentVillageBtn.classList.add('border-primary-500', 'bg-primary-50/30', 'dark:border-primary-500/80', 'dark:bg-primary-950/40');
        }
    }

    function focusVillageDirectory(villageId) {
        const layer = villageLayers[villageId];
        const village = villageDirectoryData.find(v => v.id === villageId);

        if (village) {
            if (layer) {
                map.fitBounds(layer.getBounds(), { padding: [24, 24], maxZoom: 15 });
                layer.openPopup();
            }
            highlightVillageInfo(village);

            if (window.innerWidth < 1024) {
                const mapEl = document.getElementById('spatialMap');
                if (mapEl) {
                    mapEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        }
    }
</script>
@endpush
