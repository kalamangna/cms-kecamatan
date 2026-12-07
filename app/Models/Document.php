<?php

namespace App\Models;

use App\Traits\BelongsToKecamatan;
use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use BelongsToKecamatan, HasSlug, SoftDeletes;

    public const CATEGORY_OPTIONS = [
        'sk_camat' => 'Keputusan Camat',
        'se_camat' => 'Surat Edaran Camat',
        'standar_pelayanan' => 'Standar Pelayanan',
        'perencanaan' => 'Dokumen Perencanaan',
        'laporan' => 'Laporan Penyelenggaraan',
        'lainnya' => 'Dokumen Lainnya',
    ];

    public const INFORMATION_CLASSIFICATION_OPTIONS = [
        'berkala' => 'Informasi Berkala',
        'serta_merta' => 'Informasi Serta-Merta',
        'setiap_saat' => 'Informasi Setiap Saat',
    ];

    protected $fillable = [
        'kecamatan_id', 'title',
        'slug',
        'file',
        'description',
        'category',
        'information_classification',
        'document_number',
        'year',
        'published_date',
    ];

    protected $casts = [
        'year' => 'integer',
        'published_date' => 'date',
    ];

    public function getCategoryLabelAttribute(): ?string
    {
        return self::CATEGORY_OPTIONS[$this->category] ?? null;
    }

    public function getInformationClassificationLabelAttribute(): ?string
    {
        return self::INFORMATION_CLASSIFICATION_OPTIONS[$this->information_classification] ?? null;
    }
}
