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
@endphp

@section('title', 'Peta Spasial | Kecamatan ' . ($site_settings['village_name'] ?? ''))
@section('meta_description', 'Peta interaktif batas wilayah ' . $directoryNoun . ', fasilitas umum, kantor pemerintahan, dan lokasi penting Kecamatan ' . ($site_settings['village_name'] ?? '') . '.')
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
                <div class="bg-white dark:bg-slate-900 rounded-3xl p-2 border border-slate-200/80 dark:border-slate-700 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 relative overflow-hidden h-[360px] sm:h-[420px] md:h-[460px] lg:h-[min(600px,calc(100dvh-8rem))] min-h-[320px] z-0">
                    <div id="spatialMap" class="w-full h-full rounded-2xl absolute inset-0 z-0"></div>
                </div>
            </div>

            {{-- Sidebar (Daftar Wilayah) --}}
            <div class="lg:col-span-5 xl:col-span-4">

                {{-- Daftar Desa dan Kelurahan --}}
                <div class="w-full bg-white dark:bg-slate-900 rounded-3xl p-4 sm:p-5 xl:p-6 border border-slate-200/80 dark:border-slate-700 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 flex flex-col gap-4">
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100 dark:border-slate-800">
                        <h2 class="text-sm font-heading font-extrabold text-slate-900 dark:text-slate-100 flex items-center gap-2">
                            <i class="fa-solid fa-map-location-dot text-primary-600 dark:text-primary-400" aria-hidden="true"></i>
                            <span>{{ $directoryLabel }}</span>
                        </h2>
                        <span class="text-xs font-bold text-slate-500 dark:text-slate-400 tabular-nums">{{ $villageDirectories->count() }}</span>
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
    /* Polygon tidak dapat difokuskan lewat keyboard, jadi outline hanya muncul sebagai kotak pembatas saat diklik di Chrome */
    .leaflet-container path.leaflet-interactive:focus {
        outline: none;
    }
    .leaflet-popup-content {
        margin: 12px 16px;
    }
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
    html.dark .leaflet-bar,
    html.dark .leaflet-control-layers {
        border-color: #334155;
    }
    html.dark .leaflet-bar a,
    html.dark .leaflet-control-layers {
        background-color: #0f172a;
        color: #f1f5f9;
        border-color: #334155;
    }
    html.dark .leaflet-bar a:hover {
        background-color: #1e293b;
    }
    html.dark .leaflet-bar a.leaflet-disabled {
        background-color: #0f172a;
        color: #475569;
    }
    html.dark .leaflet-control-attribution {
        background-color: rgba(15, 23, 42, 0.85);
        color: #94a3b8;
    }
    html.dark .leaflet-control-attribution a {
        color: #cbd5e1;
    }
    html.dark .leaflet-tooltip {
        background-color: #0f172a;
        color: #f1f5f9;
        border-color: #334155;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
    }
    html.dark .leaflet-tooltip-top::before {
        border-top-color: #0f172a;
    }
    html.dark .leaflet-tooltip-bottom::before {
        border-bottom-color: #0f172a;
    }
</style>

<script>
    let map;
    const villageDirectoryData = @json($villageDirectories);
    const villageLayers = {};
    const villagePopups = {};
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
                });

                // Popup dibuka manual lewat selectVillage agar klik polygon dan klik sidebar memakai alur yang sama
                villagePopups[village.id] = L.popup({ autoPan: false, maxWidth: 260 }).setContent(`
                    <div class="text-slate-800 dark:text-slate-200 font-sans min-w-44 space-y-1">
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
                    selectVillage(village.id);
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
                link.innerHTML = '<i class="fa-solid fa-expand text-xs" aria-hidden="true"></i>';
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

    function highlightVillageListItem(villageId) {
        document.querySelectorAll('[id^="btn-village-"]').forEach(btn => {
            btn.classList.remove('border-primary-500', 'bg-primary-50/30', 'dark:border-primary-500/80', 'dark:bg-primary-950/40');
        });
        const currentVillageBtn = document.getElementById(`btn-village-${villageId}`);
        if (currentVillageBtn) {
            currentVillageBtn.classList.add('border-primary-500', 'bg-primary-50/30', 'dark:border-primary-500/80', 'dark:bg-primary-950/40');

            // Gulir hanya kontainer daftar, bukan halaman, agar posisi peta tidak bergeser
            const listEl = currentVillageBtn.parentElement;
            if (listEl) {
                const top = currentVillageBtn.offsetTop - listEl.offsetTop - (listEl.clientHeight - currentVillageBtn.offsetHeight) / 2;
                listEl.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
            }
        }
    }

    function selectVillage(villageId, options = {}) {
        const layer = villageLayers[villageId];
        const popup = villagePopups[villageId];
        if (!layer || !popup) return;

        map.fitBounds(layer.getBounds(), { padding: [24, 24], maxZoom: 15 });
        popup.setLatLng(layer.getBounds().getCenter()).openOn(map);
        highlightVillageListItem(villageId);

        if (options.scrollToMap && window.innerWidth < 1024) {
            const mapEl = document.getElementById('spatialMap');
            if (mapEl) {
                mapEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    }

    function focusVillageDirectory(villageId) {
        selectVillage(villageId, { scrollToMap: true });
    }
</script>
@endpush
