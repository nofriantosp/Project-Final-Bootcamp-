<?php

namespace App\Http\Controllers;

use App\Models\AbsensiHalaqah;
use App\Models\MasterSurah;
use App\Models\Musyrif;
use App\Models\PesanWaliMusyrif;
use App\Models\ProgresJuzSantri;
use App\Models\SetoranHafalan;
use Illuminate\Http\Request;

class MusyrifDashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'musyrif') {
            abort(403, 'Halaman ini khusus untuk Musyrif / Pembimbing Halaqah.');
        }

        $musyrif = Musyrif::with('halaqah.anggotaAktif')
            ->where('id_user', $user->id)
            ->firstOrFail();

        $daftarHalaqah = $musyrif->halaqah;
        $santriBimbingan = $daftarHalaqah->flatMap->anggotaAktif->unique('id_santri')->values();
        $idSantriList = $santriBimbingan->pluck('id_santri');

        // Daftar surah dari tabel master_surah untuk dropdown input setoran
        $daftarSurah = MasterSurah::orderBy('id_surah')->get();

        // 15 riwayat setoran terbaru yang diampu musyrif ini
        $riwayatSetoran = SetoranHafalan::with(['santri', 'surahMulai', 'surahSelesai'])
            ->where('id_musyrif', $musyrif->id_musyrif)
            ->orderByDesc('waktu_setoran')
            ->limit(15)
            ->get();

        // Peringatan Juz yang belum di-muraja'ah lebih dari 14 hari
        $peringatanMurajaah = ProgresJuzSantri::with('santri')
            ->whereIn('id_santri', $idSantriList)
            ->whereIn('status_juz', ['Lulus_Tasmi', 'Siap_Ujian'])
            ->where(function ($query) {
                $query->whereNull('terakhir_murajaah')
                      ->orWhere('terakhir_murajaah', '<=', now()->subDays(14)->toDateString());
            })
            ->get();

        // Pesan masuk dari Wali Santri
        $pesanWali = PesanWaliMusyrif::with('wali')
            ->where('id_musyrif', $musyrif->id_musyrif)
            ->orderByDesc('waktu_kirim')
            ->limit(10)
            ->get();

        return view('musyrif.dashboard', compact(
            'musyrif',
            'daftarHalaqah',
            'santriBimbingan',
            'daftarSurah',
            'riwayatSetoran',
            'peringatanMurajaah',
            'pesanWali'
        ));
    }

    public function simpanAbsensi(Request $request)
    {
        $validated = $request->validate([
            'id_santri'        => 'required|exists:santri,id_santri',
            'id_halaqah'       => 'required|exists:halaqah,id_halaqah',
            'id_musyrif'       => 'required|exists:musyrif,id_musyrif',
            'tanggal'          => 'required|date',
            'sesi_waktu'       => 'required|in:Subuh,Ashar,Maghrib',
            'status_kehadiran' => 'required|in:Hadir,Sakit,Izin,Alfa',
            'keterangan'       => 'nullable|string|max:255',
        ]);

        AbsensiHalaqah::updateOrCreate(
            [
                'id_santri'  => $validated['id_santri'],
                'tanggal'    => $validated['tanggal'],
                'sesi_waktu' => $validated['sesi_waktu'],
            ],
            [
                'id_halaqah'       => $validated['id_halaqah'],
                'id_musyrif'       => $validated['id_musyrif'],
                'status_kehadiran' => $validated['status_kehadiran'],
                'keterangan'       => $validated['keterangan'] ?? null,
            ]
        );

        return back()->with('success', 'Presensi kehadiran halaqah berhasil disimpan.');
    }
}