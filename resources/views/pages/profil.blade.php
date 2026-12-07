@extends('layouts.app')

@section('title', 'Profil Kecamatan | Kecamatan ' . ($site_settings['village_name'] ?? ''))
@section('meta_description', 'Profil lengkap sejarah pembentukan, letak geografis, visi dan misi Kecamatan ' . ($site_settings['village_name'] ?? '') . '.')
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
                    description="Informasi sejarah kecamatan belum diisi oleh pengelola." 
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
                        <i class="fa-solid fa-eye text-white"></i>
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
                    <i class="fa-solid fa-eye"></i>
                </div>
                <span class="text-slate-500 dark:text-slate-400 font-black text-[11px] uppercase tracking-widest">Visi</span>
            </div>
            <x-empty-state 
                icon="fa-solid fa-eye" 
                title="Visi Belum Tersedia" 
                description="Informasi visi kecamatan belum diisi oleh pengelola." 
            />
        </div>
        @endif

        {{-- Misi Card --}}
        <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-8 md:p-10 lg:p-14 border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 rounded-2xl bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 flex items-center justify-center">
                    <i class="fa-solid fa-list-check"></i>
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
                        description="Informasi misi kecamatan belum diisi oleh pengelola." 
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

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
            {{-- Luas Wilayah --}}
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 text-center">
                <div class="w-14 h-14 rounded-2xl bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 flex items-center justify-center text-xl mx-auto mb-5">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 mb-2">Luas Wilayah</p>
                <p class="text-4xl font-heading font-black tracking-tight text-slate-900 dark:text-slate-100">{{ $site_settings['village_area'] ?? '—' }}</p>
                <p class="text-slate-400 dark:text-slate-500 font-bold text-sm mt-1">{{ $site_settings['village_area_unit'] ?? 'km²' }}</p>
            </div>

            {{-- Populasi --}}
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 text-center">
                <div class="w-14 h-14 rounded-2xl bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 flex items-center justify-center text-xl mx-auto mb-5">
                    <i class="fa-solid fa-users"></i>
                </div>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 mb-2">Populasi</p>
                <p class="text-4xl font-heading font-black tracking-tight text-slate-900 dark:text-slate-100">{{ number_format($totalPenduduk ?? 0, 0, ',', '.') }}</p>
                <p class="text-slate-400 dark:text-slate-500 font-bold text-sm mt-1">Jiwa</p>
            </div>

            {{-- Jumlah Desa dan Kelurahan --}}
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 text-center">
                <div class="w-14 h-14 rounded-2xl bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 flex items-center justify-center text-xl mx-auto mb-5">
                    <i class="fa-solid fa-map-pin"></i>
                </div>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 mb-2">Wilayah Binaan</p>
                <p class="text-4xl font-heading font-black tracking-tight text-slate-900 dark:text-slate-100">{{ number_format($totalWilayah ?? 0, 0, ',', '.') }}</p>
                <p class="text-slate-400 dark:text-slate-500 font-bold text-xs mt-1">{{ number_format($totalDesa ?? 0, 0, ',', '.') }} Desa, {{ number_format($totalKelurahan ?? 0, 0, ',', '.') }} Kelurahan</p>
            </div>

            {{-- Topografi --}}
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 text-center">
                <div class="w-14 h-14 rounded-2xl bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 flex items-center justify-center text-xl mx-auto mb-5">
                    <i class="fa-solid fa-mountain-sun"></i>
                </div>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 mb-2">Topografi</p>
                <p class="text-xl font-heading font-black tracking-tight text-slate-900 dark:text-slate-100 mt-2.5 line-clamp-2" title="{{ $site_settings['village_topography'] ?? '—' }}">{{ $site_settings['village_topography'] ?? '—' }}</p>
                <p class="text-slate-400 dark:text-slate-500 font-bold text-sm mt-1">Wilayah</p>
            </div>
        </div>

        {{-- Daftar Desa dan Kelurahan Binaan --}}
        <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
            <div class="mb-8 text-center">
                <h3 class="text-2xl md:text-3xl font-heading font-black tracking-tight text-slate-900 dark:text-slate-100 mb-2">Daftar Desa dan Kelurahan Binaan</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">Direktori wilayah administratif desa dan kelurahan di lingkungan kecamatan.</p>
            </div>

            @if(($villageDirectories ?? collect())->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($villageDirectories as $village)
                        <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 flex flex-col justify-between gap-4">
                            <div>
                                <div class="flex items-start justify-between gap-3 mb-4">
                                    <div>
                                        <p class="text-[10px] font-black uppercase tracking-widest text-primary-600 dark:text-primary-400">{{ ucfirst($village->type) }}</p>
                                        <h4 class="text-xl font-heading font-black text-slate-900 dark:text-slate-100">{{ $village->name }}</h4>
                                    </div>
                                    <span class="text-xs font-bold text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 px-3 py-1 rounded-full shrink-0">
                                        {{ ucfirst($village->type) }}
                                    </span>
                                </div>

                                @if(filled($village->head_name))
                                    <div class="space-y-1 text-sm">
                                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">{{ $village->type === 'kelurahan' ? 'Lurah' : 'Kepala Desa' }}</p>
                                        <p class="font-bold text-slate-800 dark:text-slate-100">{{ $village->head_name }}</p>
                                    </div>
                                @endif
                            </div>

                            @if(filled($village->website_url))
                                <div class="pt-4 border-t border-slate-100 dark:border-slate-800">
                                    <a href="{{ $village->website_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-xs font-bold text-primary-700 dark:text-primary-400 hover:underline">
                                        Kunjungi Portal Wilayah <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state
                    icon="fa-solid fa-map-pin"
                    title="Belum ada data wilayah binaan"
                    description="Data desa dan kelurahan binaan belum ditambahkan oleh pengelola."
                />
            @endif
        </div>

    </div>
</section>

@endsection
