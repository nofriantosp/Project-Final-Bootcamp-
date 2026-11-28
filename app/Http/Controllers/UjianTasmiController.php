<?php

namespace App\Http\Controllers;

use App\Models\AntreanNotifikasiWa;
use App\Models\ProgresJuzSantri;
use App\Models\Santri;
use App\Models\UjianTasmi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UjianTasmiController extends Controller
{
    /**
     * Input nilai ujian kenaikan Juz oleh Tim Penguji (Lajnah)
     * + Otomatis memasukkan notifikasi kelulusan ke antrean WhatsApp orang tua
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_santri'        => 'required|exists:santri,id_santri',
            'id_penguji'       => 'required|exists:musyrif,id_musyrif',
            'tanggal_ujian'    => 'required|date',
            'kategori_ujian'   => 'required|in:Per_Juz,Kelipatan_5_Juz,Khatam_30_Juz',
            'nomor_juz'        => 'required|integer|between:1,30',
            'nilai_kelancaran' => 'required|integer|between:0,100',
            'nilai_tajwid'     => 'required|integer|between:0,100',
            'nilai_fashahah'   => 'required|integer|between:0,100',
        ]);

        // Bobot penilaian: Kelancaran 50%, Tajwid 30%, Fashahah 20%
        $nilaiAkhir = round(
            ($validated['nilai_kelancaran'] * 0.50) +
            ($validated['nilai_tajwid'] * 0.30) +
            ($validated['nilai_fashahah'] * 0.20),
            2
        );

        $statusLulus = $nilaiAkhir >= 75 ? 'Lulus' : 'Mengulang';
        $nomorSyahadah = $statusLulus === 'Lulus'
            ? 'SYH-' . date('Y') . '-' . strtoupper(Str::random(6))
            : null;

        DB::transaction(function () use ($validated, $nilaiAkhir, $statusLulus, $nomorSyahadah) {
            $ujian = UjianTasmi::create([
                'id_santri'        => $validated['id_santri'],
                'id_penguji'       => $validated['id_penguji'],
                'tanggal_ujian'    => $validated['tanggal_ujian'],
                'kategori_ujian'   => $validated['kategori_ujian'],
                'juz_diuji'        => 'Juz ' . $validated['nomor_juz'],
                'nilai_kelancaran' => $validated['nilai_kelancaran'],
                'nilai_tajwid'     => $validated['nilai_tajwid'],
                'nilai_fashahah'   => $validated['nilai_fashahah'],
                'nilai_akhir'      => $nilaiAkhir,
                'status_lulus'     => $statusLulus,
                'nomor_syahadah'   => $nomorSyahadah,
            ]);

            if ($statusLulus === 'Lulus') {
                // 1. Perbarui status Juz menjadi Lulus_Tasmi
                ProgresJuzSantri::updateOrCreate(
                    [
                        'id_santri' => $validated['id_santri'],
                        'nomor_juz' => $validated['nomor_juz'],
                    ],
                    [
                        'status_juz'         => 'Lulus_Tasmi',
                        'persentase_selesai' => 100.00,
                        'tanggal_lulus'      => $validated['tanggal_ujian'],
                    ]
                );

                // 2. Hitung ulang total Juz lulus santri
                $santri = Santri::with('wali')->findOrFail($validated['id_santri']);
                $totalLulus = ProgresJuzSantri::where('id_santri', $santri->id_santri)
                    ->where('status_juz', 'Lulus_Tasmi')
                    ->count();
                $santri->update(['total_juz_tercapai' => $totalLulus]);

                // 3. Antrekan pesan WhatsApp ke seluruh Wali Santri yang mengaktifkan notifikasi
                foreach ($santri->wali as $wali) {
                    if ($wali->pivot->terima_notif_wa) {
                        $pesanWa = "Assalamu'alaikum Bapak/Ibu {$wali->nama_lengkap}.\n\n"
                            . "Alhamdulillah, ananda *{$santri->nama_lengkap}* dinyatakan *LULUS* Ujian Tasmi' *Juz {$validated['nomor_juz']}* "
                            . "dengan nilai akhir *{$nilaiAkhir}*.\n"
                            . "Total capaian hafalan saat ini: *{$totalLulus} Juz*.\n"
                            . "No. Syahadah: {$nomorSyahadah}.\n\n"
                            . "Detail lengkap dapat dilihat pada Portal Monitoring Wali Santri.";

                        AntreanNotifikasiWa::create([
                            'id_wali'        => $wali->id_wali,
                            'id_santri'      => $santri->id_santri,
                            'nomor_tujuan'   => $wali->no_whatsapp,
                            'kategori_pesan' => 'Lulus_Ujian',
                            'isi_pesan'      => $pesanWa,
                            'jadwal_kirim'   => now(),
                            'status_kirim'   => 'Pending',
                        ]);
                    }
                }
            }
        });

        return back()->with('success', "Hasil ujian tasmi' berhasil disimpan (Status: {$statusLulus}).");
    }
}
