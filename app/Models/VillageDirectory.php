<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\BelongsToKecamatan;
use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VillageDirectory extends Model
{
    use Auditable, BelongsToKecamatan, HasSlug, SoftDeletes;

    protected $fillable = [
        'kecamatan_id',
        'name',
        'slug',
        'type',
        'head_name',
        'website_url',
        'area_sq_km',
        'population_count',
        'geojson',
        'order',
        'is_active',
    ];

    protected $casts = [
        'area_sq_km' => 'decimal:2',
        'population_count' => 'integer',
        'order' => 'integer',
        'is_active' => 'boolean',
    ];
}
