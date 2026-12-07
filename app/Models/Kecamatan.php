<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kecamatan extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'code',
        'domain',
        'simpeg_unit_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Menghasilkan cache key yang terisolasi untuk kecamatan ini.
     */
    public function cacheKey(string $key): string
    {
        return "kec_{$this->id}_{$key}";
    }

    /**
     * Menghasilkan path penyimpanan berkas yang terisolasi per kecamatan.
     */
    public function storagePath(string $path = ''): string
    {
        return trim($this->slug.'/'.ltrim($path, '/'), '/');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function settings(): HasMany
    {
        return $this->hasMany(Setting::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }

    public function popupInfographics(): HasMany
    {
        return $this->hasMany(PopupInfographic::class);
    }

    public function officials(): HasMany
    {
        return $this->hasMany(Official::class);
    }

    public function institutions(): HasMany
    {
        return $this->hasMany(Institution::class);
    }

    public function kecamatanPotentials(): HasMany
    {
        return $this->hasMany(KecamatanPotential::class);
    }

    public function publicFacilities(): HasMany
    {
        return $this->hasMany(PublicFacility::class);
    }

    public function villageDirectories(): HasMany
    {
        return $this->hasMany(VillageDirectory::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function serviceRequests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    public function guestBooks(): HasMany
    {
        return $this->hasMany(GuestBook::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function datasets(): HasMany
    {
        return $this->hasMany(Dataset::class);
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class);
    }

    public function statisticCategories(): HasMany
    {
        return $this->hasMany(StatisticCategory::class);
    }

    public function statisticIndicators(): HasMany
    {
        return $this->hasMany(StatisticIndicator::class);
    }

    public function statisticData(): HasMany
    {
        return $this->hasMany(StatisticData::class);
    }

    public function visitorLogs(): HasMany
    {
        return $this->hasMany(VisitorLog::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }
}
