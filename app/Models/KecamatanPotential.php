<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\BelongsToKecamatan;
use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KecamatanPotential extends Model
{
    use Auditable, BelongsToKecamatan, HasSlug, SoftDeletes;

    protected $table = 'kecamatan_potentials';

    protected $fillable = [
        'kecamatan_id',
        'title',
        'slug',
        'category',
        'description',
        'image',
        'is_active',
        'location',
        'contact',
        'is_featured',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];
}
