<?php

namespace App\Traits;

use App\Models\Kecamatan;
use App\Services\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToKecamatan
{
    /**
     * Mendaftarkan global scope dan auto-assignment kecamatan_id saat create.
     */
    public static function bootBelongsToKecamatan(): void
    {
        static::addGlobalScope('kecamatan', function (Builder $builder): void {
            $tenantId = app(TenantContext::class)->id();
            if ($tenantId !== null) {
                $builder->where($builder->qualifyColumn('kecamatan_id'), $tenantId);
            }
        });

        static::creating(function (Model $model): void {
            if (empty($model->kecamatan_id)) {
                $tenantId = app(TenantContext::class)->id();
                if ($tenantId !== null) {
                    $model->kecamatan_id = $tenantId;
                }
            }
        });
    }

    /**
     * Relasi ke entitas kecamatan pemilik data.
     */
    public function kecamatan(): BelongsTo
    {
        return $this->belongsTo(Kecamatan::class);
    }
}
