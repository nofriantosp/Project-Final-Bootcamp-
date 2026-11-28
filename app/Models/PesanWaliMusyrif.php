<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PesanWaliMusyrif extends Model
{
    protected $table = 'pesan_wali_musyrif';
    protected $primaryKey = 'id_pesan';

    protected $fillable = [
        'id_santri',
        'id_wali',
        'id_musyrif',
        'pengirim',
        'subjek',
        'isi_pesan',
        'waktu_kirim',
        'sudah_dibaca',
    ];

    protected $casts = [
        'waktu_kirim' => 'datetime',
        'sudah_dibaca' => 'boolean',
    ];

    public function wali(): BelongsTo
    {
        return $this->belongsTo(WaliSantri::class, 'id_wali');
    }

    public function musyrif(): BelongsTo
    {
        return $this->belongsTo(Musyrif::class, 'id_musyrif');
    }
}
