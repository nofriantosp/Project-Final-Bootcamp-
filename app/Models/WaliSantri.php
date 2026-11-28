<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class WaliSantri extends Model
{
    protected $table = 'wali_santri';
    protected $primaryKey = 'id_wali';

    protected $fillable = [
        'id_user',
        'nik_wali',
        'nama_lengkap',
        'hubungan',
        'no_whatsapp',
        'email',
        'alamat',
        'pekerjaan',
        'status_verifikasi',
    ];

    protected $casts = [
        'status_verifikasi' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function anakSantri(): BelongsToMany
    {
        return $this->belongsToMany(Santri::class, 'relasi_wali_santri', 'id_wali', 'id_santri')
                    ->withPivot(['hak_akses', 'terima_notif_wa'])
                    ->withTimestamps();
    }
}
