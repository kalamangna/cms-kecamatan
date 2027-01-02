@extends('layouts.app')

@section('title', 'Profil Kecamatan | Kecamatan ' . ($site_settings['village_name'] ?? ''))
@section('meta_description', 'Visi, misi, sejarah, luas wilayah, serta gambaran umum pemerintahan dan kondisi geografis Kecamatan ' . ($site_settings['village_name'] ?? '') . ' bagi publik.')
@section('meta_image', asset('img/meta.webp'))

@section('content')

{{-- ===================== HERO ===================== --}}
<x-page-header
    breadcrumb="Profil"
    title="Profil"
    highlight="Kecamatan"
    :description="'Visi, misi, sejarah, dan gambaran umum wilayah Kecamatan ' . ($site_settings['village_name'] ?? '') . '.'"
/>

{{-- ===================== SECTION 1: SEJARAH KECAMATAN ===================== --}}
<section class="bg-white dark:bg-slate-900 py-16 md:py-20 lg:py-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h2 class="text-3xl md:text-4xl font-heading font-black tracking-tight text-slate-900 dark:text-slate-100 mb-2">Sejarah Kecamatan</h2>
        </div>
        <div class="prose prose-slate dark:prose-invert max-w-prose text-slate-600 dark:text-slate-300 leading-relaxed font-medium">
            @if(!empty(trim(strip_tags($site_settings['village_history'] ?? ''))))
                {!! \App\Support\HtmlSanitizer::sanitize($site_settings['village_history']) !!}
            @else
                <x-empty-state 
                    icon="fa-solid fa-clock-rotate-left" 
                    title="Sejarah Belum Tersedia" 
                />
            @endif
        </div>
    </div>
</section>

{{-- ===================== SECTION 2: VISI & MISI ===================== --}}
<section class="bg-slate-50 dark:bg-slate-950 py-16 md:py-20 lg:py-28 border-y border-slate-200 dark:border-slate-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12 text-center">
            <h2 class="text-3xl md:text-4xl font-heading font-black tracking-tight text-slate-900 dark:text-slate-100 mb-2">Visi &amp; Misi</h2>
        </div>

        {{-- Visi Card --}}
        @if(!empty(trim(strip_tags($site_settings['village_vision'] ?? ''))))
        <div class="relative bg-gradient-to-br from-primary-600 to-primary-800 rounded-3xl p-6 sm:p-8 md:p-10 lg:p-14 text-white mb-10 shadow-2xl shadow-primary-200/60 overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2 blur-2xl pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-black/10 rounded-full translate-y-1/2 -translate-x-1/2 blur-2xl pointer-events-none"></div>
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-2xl bg-white/20 flex items-center justify-center">
                        <i class="fa-solid fa-eye text-white" aria-hidden="true"></i>
                    </div>
                    <span class="text-primary-200 font-black text-[11px] uppercase tracking-widest">Visi</span>
                </div>
                <p class="text-xl sm:text-2xl md:text-3xl font-heading font-extrabold italic leading-relaxed">
                    "{{ $site_settings['village_vision'] }}"
                </p>
            </div>
        </div>
        @else
        <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-8 md:p-10 lg:p-14 border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 mb-10">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-2xl bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 flex items-center justify-center">
                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                </div>
                <span class="text-slate-500 dark:text-slate-400 font-black text-[11px] uppercase tracking-widest">Visi</span>
            </div>
            <x-empty-state 
                icon="fa-solid fa-eye" 
                title="Visi Belum Tersedia" 
            />
        </div>
        @endif

        {{-- Misi Card --}}
        <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-8 md:p-10 lg:p-14 border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 rounded-2xl bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 flex items-center justify-center">
                    <i class="fa-solid fa-list-check" aria-hidden="true"></i>
                </div>
                <span class="text-slate-500 dark:text-slate-400 font-black text-[11px] uppercase tracking-widest">Misi</span>
            </div>
            <div class="prose prose-slate dark:prose-invert max-w-prose text-slate-600 dark:text-slate-300 font-medium">
                @if(!empty(trim(strip_tags($site_settings['village_mission'] ?? ''))))
                    {!! \App\Support\HtmlSanitizer::sanitize($site_settings['village_mission']) !!}
                @else
                    <x-empty-state 
                        icon="fa-solid fa-list-check" 
                        title="Misi Belum Tersedia" 
                    />
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ===================== SECTION 3: KARAKTERISTIK WILAYAH ===================== --}}
<section class="bg-white dark:bg-slate-900 py-16 md:py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12 text-center">
            <h2 class="text-3xl md:text-4xl font-heading font-black tracking-tight text-slate-900 dark:text-slate-100 mb-2">Karakteristik Wilayah</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Luas Wilayah --}}
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 text-center">
                <div class="w-14 h-14 rounded-2xl bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 flex items-center justify-center text-xl mx-auto mb-5">
                    <i class="fa-solid fa-map-location-dot" aria-hidden="true"></i>
                </div>
                <p class="text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Luas Wilayah</p>
                <p class="text-4xl font-heading font-black tracking-tight tabular-nums text-slate-900 dark:text-slate-100">{{ $site_settings['village_area'] ?? '—' }}</p>
                <p class="text-slate-500 dark:text-slate-400 font-bold text-sm mt-1">km²</p>
            </div>

            {{-- Populasi --}}
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 text-center">
                <div class="w-14 h-14 rounded-2xl bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 flex items-center justify-center text-xl mx-auto mb-5">
                    <i class="fa-solid fa-users" aria-hidden="true"></i>
                </div>
                <p class="text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Populasi</p>
                <p class="text-4xl font-heading font-black tracking-tight tabular-nums text-slate-900 dark:text-slate-100">{{ number_format($totalPenduduk ?? 0, 0, ',', '.') }}</p>
                <p class="text-slate-500 dark:text-slate-400 font-bold text-sm mt-1">Jiwa</p>
            </div>

            {{-- Jumlah Desa dan Kelurahan --}}
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 text-center">
                <div class="w-14 h-14 rounded-2xl bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 flex items-center justify-center text-xl mx-auto mb-5">
                    <i class="fa-solid fa-map-pin" aria-hidden="true"></i>
                </div>
                <p class="text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Wilayah Administratif</p>
                <p class="text-4xl font-heading font-black tracking-tight tabular-nums text-slate-900 dark:text-slate-100">{{ number_format($totalWilayah ?? 0, 0, ',', '.') }}</p>
                @php
                    $wilayahBreakdown = collect([
                        ($totalDesa ?? 0) > 0 ? number_format($totalDesa, 0, ',', '.') . ' Desa' : null,
                        ($totalKelurahan ?? 0) > 0 ? number_format($totalKelurahan, 0, ',', '.') . ' Kelurahan' : null,
                    ])->filter()->implode(', ');
                @endphp
                <p class="text-slate-500 dark:text-slate-400 font-bold text-xs mt-1">{{ $wilayahBreakdown !== '' ? $wilayahBreakdown : 'Belum ada data' }}</p>
            </div>

            {{-- Kepadatan Penduduk --}}
            @php
                $rawArea = str_replace(',', '.', trim((string) ($site_settings['village_area'] ?? '')));
                $areaKm2 = is_numeric($rawArea) ? (float) $rawArea : 0.0;
                $density = ($areaKm2 > 0 && ($totalPenduduk ?? 0) > 0)
                    ? (int) round($totalPenduduk / $areaKm2)
                    : null;
            @endphp
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 text-center">
                <div class="w-14 h-14 rounded-2xl bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 flex items-center justify-center text-xl mx-auto mb-5">
                    <i class="fa-solid fa-chart-simple" aria-hidden="true"></i>
                </div>
                <p class="text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Kepadatan</p>
                <p class="text-4xl font-heading font-black tracking-tight tabular-nums text-slate-900 dark:text-slate-100">{{ $density !== null ? number_format($density, 0, ',', '.') : '—' }}</p>
                <p class="text-slate-500 dark:text-slate-400 font-bold text-sm mt-1">Jiwa/km²</p>
            </div>
        </div>

    </div>
</section>

@endsection
