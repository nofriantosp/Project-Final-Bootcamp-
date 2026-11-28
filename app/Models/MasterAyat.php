<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MasterAyat extends Model
{
    protected $table = 'master_ayat';
    protected $primaryKey = 'id_ayat';
    public $timestamps = false;

    protected $fillable = [
        'id_surah',
        'nomor_ayat',
        'teks_arab',
        'teks_latin',
        'terjemahan_id',
        'juz',
        'halaman_mushaf',
    ];

    public function surah(): BelongsTo
    {
        return $this->belongsTo(MasterSurah::class, 'id_surah', 'id_surah');
    }
}
