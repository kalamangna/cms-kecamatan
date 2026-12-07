<?php

namespace App\Models;

use App\Traits\BelongsToKecamatan;
use Illuminate\Database\Eloquent\Model;

class StatisticIndicator extends Model
{
    use BelongsToKecamatan;

    protected $fillable = ['kecamatan_id', 'statistic_category_id', 'name', 'unit', 'mapping_column', 'mapping_operator', 'mapping_value', 'order', 'is_active'];

    public function category()
    {
        return $this->belongsTo(StatisticCategory::class, 'statistic_category_id');
    }

    public function data()
    {
        return $this->hasMany(StatisticData::class);
    }
}
