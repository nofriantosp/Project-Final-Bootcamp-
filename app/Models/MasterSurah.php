<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterSurah extends Model
{
    protected $table = 'master_surah';
    protected $primaryKey = 'id_surah';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_surah',
        'nama_surah',
        'nama_arab',
        'arti_surah',
        'tempat_turun',
        'jumlah_ayat',
        'juz_awal',
        'juz_akhir',
    ];

    public function ayat(): HasMany
    {
        return $this->hasMany(MasterAyat::class, 'id_surah', 'id_surah')->orderBy('nomor_ayat');
    }

    public function audioSurah(): HasMany
    {
        return $this->hasMany(AudioSurah::class, 'id_surah', 'id_surah');
    }
}
