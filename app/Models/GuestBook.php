<?php

namespace App\Models;

use App\Traits\BelongsToKecamatan;
use Illuminate\Database\Eloquent\Model;

class GuestBook extends Model
{
    use BelongsToKecamatan;

    protected $fillable = ['kecamatan_id', 'name', 'institution_address', 'phone', 'purpose'];
}
