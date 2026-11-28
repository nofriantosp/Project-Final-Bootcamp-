<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbsensiSantri extends Model
{
    protected $table = 'absensi_santri';
    protected $primaryKey = 'id_absensi';

    protected $fillable = [
        'id_santri',
        'id_musyrif',
        'tanggal_absensi',
        'sesi_halaqah',
        'status_kehadiran',
        'keterangan',
        'dicatat_oleh',
    ];

    protected $casts = [
        'tanggal_absensi' => 'date',
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'id_santri', 'id_santri');
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh', 'id');
    }
}
