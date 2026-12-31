<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\BelongsToKecamatan;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use Auditable;
    use BelongsToKecamatan;

    protected $fillable = ['kecamatan_id', 'key', 'value'];
}
