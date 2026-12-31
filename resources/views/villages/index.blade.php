@extends('layouts.app')

@php
    $cleanKecamatan = trim((string) preg_replace('/^(?:Desa|Kelurahan|Kecamatan)\s+/iu', '', trim((string) ($site_settings['village_name'] ?? ''))));
    $hasDesa = ($totalDesa ?? 0) > 0;
    $hasKelurahan = ($totalKelurahan ?? 0) > 0;
    $directoryTitle = match (true) {
        $hasDesa && ! $hasKelurahan => 'Daftar Desa',
        ! $hasDesa && $hasKelurahan => 'Daftar Kelurahan',
        default => 'Daftar Desa dan Kelurahan',
    };
    $directoryNoun = match (true) {
        $hasDesa && ! $hasKelurahan => 'desa',
        ! $hasDesa && $hasKelurahan => 'kelurahan',
        default => 'desa dan kelurahan',
    };
@endphp

@section('title', $directoryTitle)

@section('content')
<div class="bg-slate-50 dark:bg-slate-900/50 py-10 md:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-8">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 mb-3">
                Wilayah Administratif
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">
                {{ $directoryTitle }}
            </h1>
            <p class="mt-2 text-sm sm:text-base text-slate-600 dark:text-slate-300">
                Direktori resmi {{ $directoryNoun }} di wilayah {{ $cleanKecamatan !== '' ? 'Kecamatan ' . $cleanKecamatan : 'Kecamatan' }} beserta tautan portal layanan masing-masing wilayah.
            </p>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            @if($hasDesa && $hasKelurahan)
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('villages.index') }}"
                       class="inline-flex items-center min-h-11 px-4 rounded-lg text-sm font-medium transition {{ empty($type) ? 'bg-primary-600 text-white' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700' }}">
                        Semua Wilayah
                    </a>
                    <a href="{{ route('villages.index', ['jenis' => 'desa']) }}"
                       class="inline-flex items-center min-h-11 px-4 rounded-lg text-sm font-medium transition {{ $type === 'desa' ? 'bg-primary-600 text-white' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700' }}">
                        Desa
                    </a>
                    <a href="{{ route('villages.index', ['jenis' => 'kelurahan']) }}"
                       class="inline-flex items-center min-h-11 px-4 rounded-lg text-sm font-medium transition {{ $type === 'kelurahan' ? 'bg-primary-600 text-white' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700' }}">
                        Kelurahan
                    </a>
                </div>
            @endif
            <div class="text-sm text-slate-600 dark:text-slate-300">
                Total: <span class="font-semibold text-slate-900 dark:text-white">{{ $villages->count() }}</span> wilayah
            </div>
        </div>

        @if($villages->isEmpty())
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-10 text-center">
                <p class="text-slate-600 dark:text-slate-300">Belum ada data desa atau kelurahan.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($villages as $village)
                    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 flex flex-col justify-between gap-4 shadow-sm">
                        <div>
                            <div class="flex items-center justify-between gap-3 mb-2">
                                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">
                                    {{ ucfirst($village->type) }} {{ $village->name }}
                                </h2>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $village->type === 'kelurahan' ? 'bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-300' : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' }}">
                                    {{ ucfirst($village->type) }}
                                </span>
                            </div>

                            <dl class="mt-4 space-y-2 text-sm text-slate-600 dark:text-slate-300">
                                @if(filled($village->head_name))
                                    <div class="flex justify-between gap-2">
                                        <dt class="text-slate-500 dark:text-slate-400">
                                            {{ $village->type === 'kelurahan' ? 'Lurah' : 'Kepala Desa' }}
                                        </dt>
                                        <dd class="font-medium text-slate-900 dark:text-white text-right">
                                            {{ $village->head_name }}
                                        </dd>
                                    </div>
                                @endif
                                @if(! is_null($village->area_sq_km))
                                    <div class="flex justify-between gap-2">
                                        <dt class="text-slate-500 dark:text-slate-400">Luas Wilayah</dt>
                                        <dd class="font-medium tabular-nums text-slate-900 dark:text-white">
                                            {{ number_format((float) $village->area_sq_km, 2, ',', '.') }} Km²
                                        </dd>
                                    </div>
                                @endif
                                @if(! is_null($village->population_count))
                                    <div class="flex justify-between gap-2">
                                        <dt class="text-slate-500 dark:text-slate-400">Penduduk</dt>
                                        <dd class="font-medium tabular-nums text-slate-900 dark:text-white">
                                            {{ number_format($village->population_count, 0, ',', '.') }} Jiwa
                                        </dd>
                                    </div>
                                @endif
                            </dl>
                        </div>

                        @if(filled($village->website_url))
                            <a href="{{ $village->website_url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center justify-center min-h-11 px-4 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition">
                                Kunjungi Portal Wilayah<span class="sr-only"> {{ ucfirst($village->type) }} {{ $village->name }} (buka di tab baru)</span>
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
