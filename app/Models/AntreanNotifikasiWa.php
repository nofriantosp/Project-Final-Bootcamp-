<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AntreanNotifikasiWa extends Model
{
    protected $table = 'antrean_notifikasi_wa';
    protected $primaryKey = 'id_notif';

    protected $fillable = [
        'id_wali',
        'id_santri',
        'nomor_tujuan',
        'kategori_pesan',
        'isi_pesan',
        'jadwal_kirim',
        'status_kirim',
        'jumlah_percobaan',
    ];

    protected $casts = [
        'jadwal_kirim' => 'datetime',
    ];
}
