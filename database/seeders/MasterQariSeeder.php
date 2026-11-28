<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterQariSeeder extends Seeder
{
    public function run(): void
    {
        $qariList = [
            [
                'kode_qari'         => '05',
                'nama_qari'         => 'Syekh Misyari Rasyid Al-Afasi',
                'kategori'          => 'Syekh',
                'asal_atau_riwayat' => 'Kuwait • Riwayat Hafs an Ashim',
                'is_aktif'          => true,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'kode_qari'         => '03',
                'nama_qari'         => 'Syekh Abdurrahman As-Sudais',
                'kategori'          => 'Syekh',
                'asal_atau_riwayat' => 'Imam Masjidil Haram • Riwayat Hafs an Ashim',
                'is_aktif'          => true,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'kode_qari'         => '01',
                'nama_qari'         => 'Syekh Abdullah Al-Juhany',
                'kategori'          => 'Syekh',
                'asal_atau_riwayat' => 'Imam Masjidil Haram • Riwayat Hafs an Ashim',
                'is_aktif'          => true,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'kode_qari'         => '02',
                'nama_qari'         => 'Syekh Abdul Muhsin Al-Qasim',
                'kategori'          => 'Syekh',
                'asal_atau_riwayat' => 'Imam Masjid Nabawi • Riwayat Hafs an Ashim',
                'is_aktif'          => true,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'kode_qari'         => '04',
                'nama_qari'         => 'Syekh Ibrahim Al-Dossari',
                'kategori'          => 'Syekh',
                'asal_atau_riwayat' => 'Arab Saudi • Riwayat Hafs an Ashim',
                'is_aktif'          => true,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'kode_qari'         => 'ustadz-pesantren-1',
                'nama_qari'         => 'Ustadz Ahmad Fauzan, Lc.',
                'kategori'          => 'Ustadz',
                'asal_atau_riwayat' => 'Mudir Tahfizh Pesantren • Murottal Pembelajaran',
                'is_aktif'          => true,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
        ];

        DB::table('master_qari')->upsert(
            $qariList,
            ['kode_qari'],
            ['nama_qari', 'kategori', 'asal_atau_riwayat', 'is_aktif', 'updated_at']
        );
    }
}
