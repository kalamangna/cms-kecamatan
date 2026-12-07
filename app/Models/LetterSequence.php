<?php

namespace App\Models;

use App\Traits\BelongsToKecamatan;
use Illuminate\Database\Eloquent\Model;

class LetterSequence extends Model
{
    use BelongsToKecamatan;

    protected $fillable = [
        'kecamatan_id', 'year',
        'last_number',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'last_number' => 'integer',
        ];
    }
}
