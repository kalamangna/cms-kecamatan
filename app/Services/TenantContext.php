<?php

namespace App\Services;

use App\Models\Kecamatan;

class TenantContext
{
    private ?Kecamatan $kecamatan = null;

    /**
     * Menetapkan kecamatan aktif pada siklus request atau proses saat ini.
     */
    public function set(?Kecamatan $kecamatan): void
    {
        $this->kecamatan = $kecamatan;
    }

    /**
     * Mengambil instance kecamatan aktif.
     */
    public function get(): ?Kecamatan
    {
        return $this->kecamatan;
    }

    /**
     * Mengambil ID kecamatan aktif.
     */
    public function id(): ?int
    {
        return $this->kecamatan?->id;
    }

    /**
     * Mengambil slug kecamatan aktif.
     */
    public function slug(): string
    {
        return $this->kecamatan?->slug ?? 'default';
    }

    /**
     * Menghasilkan cache key yang terisolasi per kecamatan aktif.
     */
    public function cacheKey(string $key): string
    {
        $prefix = $this->kecamatan ? "kec_{$this->kecamatan->id}" : 'kec_global';

        return "{$prefix}_{$key}";
    }

    /**
     * Menghapus konteks kecamatan aktif.
     */
    public function reset(): void
    {
        $this->kecamatan = null;
    }
}
