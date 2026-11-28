<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbsensiHalaqah extends Model
{
    protected $table = 'absensi_halaqah';
    protected $primaryKey = 'id_absensi';

    protected $fillable = [
        'id_santri',
        'id_halaqah',
        'id_musyrif',
        'tanggal',
        'sesi_waktu',
        'status_kehadiran',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'id_santri');
    }
}
