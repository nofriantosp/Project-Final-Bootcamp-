<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class Santri extends Model
{
    protected $table = 'santri';
    protected $primaryKey = 'id_santri';

    protected $fillable = [
        'nis',
        'nama_lengkap',
        'nama_santri',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'angkatan',
        'id_halaqah',
        'id_musyrif',
        'id_wali',
        'target_juz',
        'status_aktif',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'status_aktif'  => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Santri $santri) {
            if (!empty($santri->nama_santri) && empty($santri->nama_lengkap)) {
                $santri->nama_lengkap = $santri->nama_santri;
            } elseif (!empty($santri->nama_lengkap) && empty($santri->nama_santri)) {
                $santri->nama_santri = $santri->nama_lengkap;
            }

            if (empty($santri->angkatan)) {
                $santri->angkatan = date('Y');
            }
        });

        static::creating(function (Santri $santri) {
            try {
                foreach (Schema::getColumns($santri->getTable()) as $col) {
                    $name = $col['name'];
                    if (
                        !$col['nullable'] &&
                        $col['default'] === null &&
                        !$col['auto_increment'] &&
                        !array_key_exists($name, $santri->attributes)
                    ) {
                        $type = strtolower($col['type_name'] ?? '');
                        $santri->attributes[$name] = match (true) {
                            str_contains($type, 'int'),
                            str_contains($type, 'decimal'),
                            str_contains($type, 'float'),
                            str_contains($type, 'double') => 0,
                            str_contains($type, 'year') => (int) date('Y'),
                            str_contains($type, 'date') => now()->toDateString(),
                            str_contains($type, 'time') => now()->toDateTimeString(),
                            default => '-',
                        };
                    }
                }
            } catch (\Throwable $e) {
                // Abaikan jika driver tidak mendukung pembacaan metadata kolom
            }
        });
    }

    public function getNamaSantriAttribute($value): string
    {
        return $value ?: ($this->attributes['nama_lengkap'] ?? '');
    }

    public function getNamaLengkapAttribute($value): string
    {
        return $value ?: ($this->attributes['nama_santri'] ?? '');
    }

    public function halaqah(): BelongsTo
    {
        return $this->belongsTo(Halaqah::class, 'id_halaqah', 'id_halaqah');
    }

    public function halaqahAktif(): BelongsToMany
    {
        return $this->belongsToMany(
            Halaqah::class,
            'anggota_halaqah',
            'id_santri',
            'id_halaqah'
        )->with('musyrif');
    }

    public function wali(): BelongsToMany
    {
        return $this->belongsToMany(WaliSantri::class, 'relasi_wali_santri', 'id_santri', 'id_wali')
            ->withPivot(['hak_akses', 'terima_notif_wa'])
            ->withTimestamps();
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(AbsensiSantri::class, 'id_santri', 'id_santri');
    }
}