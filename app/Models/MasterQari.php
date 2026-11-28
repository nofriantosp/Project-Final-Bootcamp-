<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterQari extends Model
{
    protected $table = 'master_qari';
    protected $primaryKey = 'id_qari';

    protected $fillable = [
        'kode_qari',
        'nama_qari',
        'kategori',
        'asal_atau_riwayat',
        'is_aktif',
    ];

    protected $casts = [
        'is_aktif' => 'boolean',
    ];

    public function audioSurah(): HasMany
    {
        return $this->hasMany(AudioSurah::class, 'id_qari', 'id_qari');
    }
}
