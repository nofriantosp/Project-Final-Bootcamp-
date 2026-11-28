<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgresJuzSantri extends Model
{
    protected $table = 'progres_juz_santri';
    protected $primaryKey = 'id_progres';

    protected $fillable = [
        'id_santri',
        'nomor_juz',
        'status_juz',
        'persentase_selesai',
        'tanggal_mulai',
        'tanggal_lulus',
        'terakhir_murajaah',
    ];

    protected $casts = [
        'persentase_selesai' => 'decimal:2',
        'tanggal_mulai' => 'date',
        'tanggal_lulus' => 'date',
        'terakhir_murajaah' => 'date',
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'id_santri');
    }
}
