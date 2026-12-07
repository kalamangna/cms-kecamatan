<?php

namespace App\Models;

use App\Traits\BelongsToKecamatan;
use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use BelongsToKecamatan, HasSlug, SoftDeletes;

    protected $fillable = ['kecamatan_id', 'name', 'slug'];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
