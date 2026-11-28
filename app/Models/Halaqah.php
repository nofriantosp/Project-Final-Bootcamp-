<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Halaqah extends Model
{
    protected $table = 'halaqah';
    protected $primaryKey = 'id_halaqah';

    protected $fillable = [
        'nama_halaqah',
        'id_musyrif',
        'kategori_tingkat',
        'tahun_ajaran',
        'status_aktif',
    ];

    public function musyrif(): BelongsTo
    {
        return $this->belongsTo(Musyrif::class, 'id_musyrif', 'id_musyrif');
    }

    public function santri(): HasMany
    {
        return $this->hasMany(Santri::class, 'id_halaqah', 'id_halaqah');
    }

    public function anggotaAktif(): BelongsToMany
    {
        return $this->belongsToMany(
            Santri::class,
            'anggota_halaqah',
            'id_halaqah',
            'id_santri'
        );
    }
}