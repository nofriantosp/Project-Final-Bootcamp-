<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SetoranHafalan extends Model
{
    protected $table = 'setoran_hafalan';
    protected $primaryKey = 'id_setoran';

    protected $fillable = [
        'id_santri',
        'id_musyrif',
        'id_surah_mulai',
        'id_surah_selesai',
        'waktu_setoran',
        'jenis_setoran',
        'ayat_mulai',
        'ayat_selesai',
        'halaman_mushaf',
        'juz',
        'predikat',
        'catatan_evaluasi',
    ];

    protected $casts = [
        'waktu_setoran' => 'datetime',
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'id_santri');
    }

    public function musyrif(): BelongsTo
    {
        return $this->belongsTo(Musyrif::class, 'id_musyrif');
    }

    public function surahMulai(): BelongsTo
    {
        return $this->belongsTo(MasterSurah::class, 'id_surah_mulai', 'id_surah');
    }

    public function surahSelesai(): BelongsTo
    {
        return $this->belongsTo(MasterSurah::class, 'id_surah_selesai', 'id_surah');
    }
}
