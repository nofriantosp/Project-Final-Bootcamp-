<?php

namespace App\Http\Controllers;

use App\Models\AbsensiHalaqah;
use App\Models\PesanWaliMusyrif;
use App\Models\ProgresJuzSantri;
use App\Models\Santri;
use App\Models\SetoranHafalan;
use App\Models\UjianTasmi;
use App\Models\WaliSantri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MonitoringWaliController extends Controller
{
    /**
     * Halaman Utama Portal Monitoring Orang Tua (Jarak Jauh)
     */
    public function dashboard(Request $request, $idSantri = null)
    {
        $user = $request->user();
        $wali = WaliSantri::with('anakSantri.halaqahAktif.musyrif')
            ->where('id_user', $user->id)
            ->firstOrFail();

        $daftarAnak = $wali->anakSantri;
        if ($daftarAnak->isEmpty()) {
            abort(404, 'Belum ada data santri yang terhubung dengan akun Anda.');
        }

        // Pilih anak pertama jika parameter $idSantri tidak diberikan
        $santriAktif = $idSantri
            ? $daftarAnak->firstWhere('id_santri', $idSantri)
            : $daftarAnak->first();

        if (!$santriAktif) {
            abort(403, 'Santri tidak ditemukan dalam daftar anak Anda.');
        }

        // 1. Peta Capaian 30 Juz (Lengkap 1 s/d 30)
        $progresTersimpan = ProgresJuzSantri::where('id_santri', $santriAktif->id_santri)
            ->get()
            ->keyBy('nomor_juz');

        $peta30Juz = [];
        for ($juz = 1; $juz <= 30; $juz++) {
            $peta30Juz[$juz] = $progresTersimpan->get($juz) ?? (object) [
                'nomor_juz'          => $juz,
                'status_juz'         => 'Belum',
                'persentase_selesai' => 0,
                'terakhir_murajaah'  => null,
            ];
        }

        // 2. Linimasa 15 Setoran Terakhir
        $riwayatSetoran = SetoranHafalan::with(['surahMulai', 'surahSelesai', 'musyrif'])
            ->where('id_santri', $santriAktif->id_santri)
            ->orderByDesc('waktu_setoran')
            ->limit(15)
            ->get();

        // 3. Statistik Kehadiran Bulan Berjalan
        $absensiBulanIni = AbsensiHalaqah::where('id_santri', $santriAktif->id_santri)
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->select('status_kehadiran', DB::raw('count(*) as total'))
            ->groupBy('status_kehadiran')
            ->pluck('total', 'status_kehadiran');

        // 4. Riwayat Ujian Tasmi'
        $riwayatUjian = UjianTasmi::with('penguji')
            ->where('id_santri', $santriAktif->id_santri)
            ->orderByDesc('tanggal_ujian')
            ->get();

        // 5. Catat jejak audit akses orang tua
        DB::table('log_akses_wali')->insert([
            'id_wali'     => $wali->id_wali,
            'id_santri'   => $santriAktif->id_santri,
            'aktivitas'   => 'Melihat dashboard monitoring hafalan anak',
            'ip_address'  => $request->ip(),
            'user_agent'  => $request->userAgent(),
            'waktu_akses' => now(),
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        // Jika diakses via API / Mobile App, kembalikan JSON
        if ($request->wantsJson()) {
            return response()->json([
                'wali'              => $wali->nama_lengkap,
                'santri_aktif'      => $santriAktif,
                'peta_30_juz'       => array_values($peta30Juz),
                'riwayat_setoran'   => $riwayatSetoran,
                'statistik_absensi' => $absensiBulanIni,
                'riwayat_ujian'     => $riwayatUjian,
            ]);
        }

        return view('wali.dashboard', compact(
            'wali',
            'daftarAnak',
            'santriAktif',
            'peta30Juz',
            'riwayatSetoran',
            'absensiBulanIni',
            'riwayatUjian'
        ));
    }

    /**
     * Fitur Kotak Pesan Satu Pintu: Orang Tua mengirim catatan/doa ke Musyrif
     */
    public function kirimPesanKeMusyrif(Request $request, $idSantri)
    {
        $validated = $request->validate([
            'subjek'    => 'required|string|max:150',
            'isi_pesan' => 'required|string|max:2000',
        ]);

        $wali = $request->attributes->get('wali_aktif');
        $santri = Santri::with('halaqahAktif')->findOrFail($idSantri);
        $halaqah = $santri->halaqahAktif->first();

        if (!$halaqah) {
            return back()->withErrors(['pesan' => 'Santri belum terdaftar pada halaqah aktif.']);
        }

        PesanWaliMusyrif::create([
            'id_santri'    => $santri->id_santri,
            'id_wali'      => $wali->id_wali,
            'id_musyrif'   => $halaqah->id_musyrif,
            'pengirim'     => 'Wali',
            'subjek'       => $validated['subjek'],
            'isi_pesan'    => $validated['isi_pesan'],
            'waktu_kirim'  => now(),
            'sudah_dibaca' => false,
        ]);

        return back()->with('success', 'Pesan Anda berhasil dikirimkan kepada Musyrif pembimbing.');
    }
}
