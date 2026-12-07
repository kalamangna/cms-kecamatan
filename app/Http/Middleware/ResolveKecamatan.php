<?php

namespace App\Http\Middleware;

use App\Models\Kecamatan;
use App\Services\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class ResolveKecamatan
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenantContext = app(TenantContext::class);

        try {
            if (! Schema::hasTable('kecamatans')) {
                return $next($request);
            }
        } catch (\Throwable $e) {
            return $next($request);
        }

        $host = strtolower($request->getHost());

        $kecamatan = Kecamatan::query()
            ->where('domain', $host)
            ->where('is_active', true)
            ->first();

        if (! $kecamatan && app()->environment('local', 'testing')) {
            $slugHeader = trim((string) $request->header('X-Kecamatan-Slug', ''));
            if ($slugHeader !== '') {
                $kecamatan = Kecamatan::query()
                    ->where('slug', $slugHeader)
                    ->where('is_active', true)
                    ->first();
            }

            if (! $kecamatan) {
                $kecamatan = Kecamatan::query()
                    ->where('is_active', true)
                    ->orderBy('id')
                    ->first();
            }
        }

        if (! $kecamatan) {
            if ($request->is('admin*') || $request->is('livewire*') || $request->is('up')) {
                return $next($request);
            }

            abort(404);
        }

        $tenantContext->set($kecamatan);

        return $next($request);
    }
}
