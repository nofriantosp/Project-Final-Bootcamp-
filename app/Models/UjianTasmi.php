<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UjianTasmi extends Model
{
    protected $table = 'ujian_tasmi';
    protected $primaryKey = 'id_ujian';

    protected $fillable = [
        'id_santri',
        'id_penguji',
        'tanggal_ujian',
        'kategori_ujian',
        'juz_diuji',
        'nilai_kelancaran',
        'nilai_tajwid',
        'nilai_fashahah',
        'nilai_akhir',
        'status_lulus',
        'nomor_syahadah',
    ];

    protected $casts = [
        'tanggal_ujian' => 'date',
        'nilai_akhir' => 'decimal:2',
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'id_santri');
    }

    public function penguji(): BelongsTo
    {
        return $this->belongsTo(Musyrif::class, 'id_penguji');
    }
}
