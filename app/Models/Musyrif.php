<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Musyrif extends Model
{
    protected $table = 'musyrif';
    protected $primaryKey = 'id_musyrif';

    protected $fillable = [
        'id_user',
        'nip',
        'nama_musyrif',
        'jenis_kelamin',
        'no_hp',
        'spesialisasi_qiraah',
        'alamat',
        'status_aktif',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function halaqah(): HasMany
    {
        return $this->hasMany(Halaqah::class, 'id_musyrif', 'id_musyrif');
    }
}