<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AudioSurah extends Model
{
    protected $table = 'audio_surah';
    protected $primaryKey = 'id_audio';

    protected $fillable = [
        'id_surah',
        'id_qari',
        'sumber_audio',
        'file_path_atau_url',
        'ukuran_file_kb',
    ];

    protected $appends = ['stream_url'];

    public function surah(): BelongsTo
    {
        return $this->belongsTo(MasterSurah::class, 'id_surah', 'id_surah');
    }

    public function qari(): BelongsTo
    {
        return $this->belongsTo(MasterQari::class, 'id_qari', 'id_qari');
    }

    public function getStreamUrlAttribute(): string
    {
        if ($this->sumber_audio === 'lokal') {
            return asset('storage/' . ltrim($this->file_path_atau_url, '/'));
        }

        return $this->file_path_atau_url;
    }
}
