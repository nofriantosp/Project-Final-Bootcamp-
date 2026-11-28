<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookmarkBacaan extends Model
{
    protected $table = 'bookmark_bacaan';
    protected $primaryKey = 'id_bookmark';

    protected $fillable = [
        'id_user',
        'id_surah',
        'nomor_ayat',
        'catatan',
        'is_terakhir_baca',
    ];

    protected $casts = [
        'is_terakhir_baca' => 'boolean',
    ];

    public function surah(): BelongsTo
    {
        return $this->belongsTo(MasterSurah::class, 'id_surah', 'id_surah');
    }
}
