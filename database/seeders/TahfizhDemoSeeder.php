<?php

namespace Database\Seeders;

use App\Models\Halaqah;
use App\Models\Musyrif;
use App\Models\ProgresJuzSantri;
use App\Models\Santri;
use App\Models\SetoranHafalan;
use App\Models\User;
use App\Models\WaliSantri;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TahfizhDemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(MasterSurahSeeder::class);

        // 1. Akun Musyrif
        $userMusyrif = User::firstOrCreate(
            ['email' => 'musyrif@pesantren.test'],
            [
                'name'      => 'Ustadz Ahmad Fauzan, Lc.',
                'username'  => 'ustadz_fauzan',
                'password'  => Hash::make('password123'),
                'role'      => 'musyrif',
                'is_active' => true,
            ]
        );

        $musyrif = Musyrif::firstOrCreate(
            ['id_user' => $userMusyrif->id],
            [
                'nip'                 => 'MSY-2026001',
                'nama_musyrif'        => 'Ustadz Ahmad Fauzan, Lc.',
                'no_hp'               => '081234567890',
                'spesialisasi_qiraah' => 'Hafs an Ashim (Sanad)',
            ]
        );

        // 2. Halaqah
        $halaqah = Halaqah::firstOrCreate(
            ['nama_halaqah' => 'Halaqah Abu Bakar Ash-Shiddiq'],
            [
                'id_musyrif'       => $musyrif->id_musyrif,
                'tahun_ajaran'     => '2026/2027',
                'kategori_tingkat' => 'Menengah',
                'kuota_maksimal'   => 15,
            ]
        );

        // 3. Akun Orang Tua / Wali Santri
        $userWali = User::firstOrCreate(
            ['email' => 'wali@pesantren.test'],
            [
                'name'      => 'Bapak Hendra Wijaya',
                'username'  => 'wali_hendra',
                'password'  => Hash::make('password123'),
                'role'      => 'wali',
                'is_active' => true,
            ]
        );

        $wali = WaliSantri::firstOrCreate(
            ['id_user' => $userWali->id],
            [
                'nama_lengkap' => 'Bapak Hendra Wijaya',
                'hubungan'     => 'Ayah',
                'no_whatsapp'  => '6281298765432',
                'email'        => 'wali@pesantren.test',
                'alamat'       => 'Jl. HR. Soebrantas, Pekanbaru',
            ]
        );

        // 4. Data Santri & Relasi ke Wali + Halaqah
        $santri = Santri::firstOrCreate(
            ['nis' => '20261001'],
            [
                'nama_lengkap'       => 'Muhammad Fatih Al-Ghifari',
                'jenis_kelamin'      => 'L',
                'jenjang'            => 'MTs',
                'angkatan'           => 2026,
                'total_juz_tercapai' => 2.00,
                'status_santri'      => 'Aktif',
            ]
        );

        $wali->anakSantri()->syncWithoutDetaching([
            $santri->id_santri => ['hak_akses' => 'Utama', 'terima_notif_wa' => true],
        ]);

        DB::table('anggota_halaqah')->updateOrInsert(
            ['id_halaqah' => $halaqah->id_halaqah, 'id_santri' => $santri->id_santri],
            ['tanggal_masuk' => now()->subMonths(3)->toDateString(), 'status_anggota' => 'Aktif']
        );

        // 5. Progres Juz & Contoh Setoran Harian
        ProgresJuzSantri::updateOrCreate(
            ['id_santri' => $santri->id_santri, 'nomor_juz' => 30],
            ['status_juz' => 'Lulus_Tasmi', 'persentase_selesai' => 100, 'tanggal_lulus' => now()->subMonth()]
        );

        ProgresJuzSantri::updateOrCreate(
            ['id_santri' => $santri->id_santri, 'nomor_juz' => 1],
            ['status_juz' => 'Proses_Ziyadah', 'persentase_selesai' => 45, 'tanggal_mulai' => now()->subWeeks(2)]
        );

        SetoranHafalan::create([
            'id_santri'        => $santri->id_santri,
            'id_musyrif'       => $musyrif->id_musyrif,
            'id_surah_mulai'   => 2,
            'id_surah_selesai' => 2,
            'waktu_setoran'    => now(),
            'jenis_setoran'    => 'Ziyadah',
            'ayat_mulai'       => 1,
            'ayat_selesai'     => 15,
            'halaman_mushaf'   => 2,
            'juz'              => 1,
            'predikat'         => 'Mumtaz',
            'catatan_evaluasi' => 'Bacaan lancar, perhatikan dengung ghunnah pada ayat 7.',
        ]);
    }
}
