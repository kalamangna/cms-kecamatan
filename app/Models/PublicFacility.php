<?php

namespace App\Models;

use App\Traits\BelongsToKecamatan;
use Illuminate\Database\Eloquent\Model;

class PublicFacility extends Model
{
    use BelongsToKecamatan;

    protected $fillable = ['kecamatan_id', 'name', 'type', 'latitude', 'longitude', 'address', 'description'];
}
