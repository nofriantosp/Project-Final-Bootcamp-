<?php

namespace App\Http\Controllers;

use App\Models\MasterSurah;
use App\Models\ProgresJuzSantri;
use App\Models\Santri;
use App\Models\SetoranHafalan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SetoranHafalanController extends Controller
{
    /**
     * Menyimpan setoran harian santri (Ziyadah / Muraja'ah) oleh Musyrif
     * sekaligus memperbarui progres Juz secara otomatis.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_santri'        => 'required|exists:santri,id_santri',
            'id_musyrif'       => 'required|exists:musyrif,id_musyrif',
            'id_surah_mulai'   => 'required|integer|between:1,114|exists:master_surah,id_surah',
            'id_surah_selesai' => 'required|integer|between:1,114|exists:master_surah,id_surah',
            'jenis_setoran'    => 'required|in:Ziyadah,Murajaah',
            'ayat_mulai'       => 'required|integer|min:1',
            'ayat_selesai'     => 'required|integer|min:1',
            'halaman_mushaf'   => 'nullable|integer|between:1,604',
            'juz'              => 'required|integer|between:1,30',
            'predikat'         => 'required|in:Mumtaz,Jayyid Jiddan,Jayyid,Maqbul,Mengulang',
            'catatan_evaluasi' => 'nullable|string|max:1000',
        ]);

        // Validasi jumlah ayat terhadap tabel master_surah (Mencegah human error)
        $surahMulai = MasterSurah::findOrFail($validated['id_surah_mulai']);
        $surahSelesai = MasterSurah::findOrFail($validated['id_surah_selesai']);

        if ($validated['ayat_mulai'] > $surahMulai->jumlah_ayat) {
            throw ValidationException::withMessages([
                'ayat_mulai' => "Surah {$surahMulai->nama_surah} hanya memiliki {$surahMulai->jumlah_ayat} ayat.",
            ]);
        }

        if ($validated['ayat_selesai'] > $surahSelesai->jumlah_ayat) {
            throw ValidationException::withMessages([
                'ayat_selesai' => "Surah {$surahSelesai->nama_surah} hanya memiliki {$surahSelesai->jumlah_ayat} ayat.",
            ]);
        }

        if ($validated['id_surah_mulai'] === $validated['id_surah_selesai'] && $validated['ayat_selesai'] < $validated['ayat_mulai']) {
            throw ValidationException::withMessages([
                'ayat_selesai' => 'Ayat selesai tidak boleh lebih kecil dari ayat mulai pada surah yang sama.',
            ]);
        }

        DB::transaction(function () use ($validated) {
            $setoran = SetoranHafalan::create([
                ...$validated,
                'waktu_setoran' => now(),
            ]);

            // Update ringkasan progres Juz untuk tampilan dashboard orang tua
            $progres = ProgresJuzSantri::firstOrCreate(
                [
                    'id_santri' => $validated['id_santri'],
                    'nomor_juz' => $validated['juz'],
                ],
                [
                    'status_juz'         => 'Proses_Ziyadah',
                    'persentase_selesai' => 0,
                    'tanggal_mulai'      => now()->toDateString(),
                ]
            );

            if ($validated['jenis_setoran'] === 'Ziyadah' && $validated['predikat'] !== 'Mengulang') {
                // Estimasi kenaikan progres per setoran (~5% per halaman/setoran standar)
                $newPercent = min(100, $progres->persentase_selesai + 5.00);
                $progres->persentase_selesai = $newPercent;
                $progres->status_juz = $newPercent >= 100 ? 'Siap_Ujian' : 'Proses_Ziyadah';
            }

            if ($validated['jenis_setoran'] === 'Murajaah') {
                $progres->terakhir_murajaah = now()->toDateString();
            }

            $progres->save();
        });

        return back()->with('success', 'Data setoran hafalan berhasil dicatat dan progres santri diperbarui.');
    }

    /**
     * Daftar Juz yang belum di-muraja'ah lebih dari 14 hari (Spaced Repetition Alert)
     */
    public function peringatanMurajaah($idSantri)
    {
        $santri = Santri::findOrFail($idSantri);
        $juzPerluMurajaah = ProgresJuzSantri::where('id_santri', $santri->id_santri)
            ->whereIn('status_juz', ['Lulus_Tasmi', 'Siap_Ujian'])
            ->where(function ($query) {
                $query->whereNull('terakhir_murajaah')
                      ->orWhere('terakhir_murajaah', '<=', now()->subDays(14)->toDateString());
            })
            ->get();

        return response()->json([
            'santri' => $santri->nama_lengkap,
            'peringatan_murajaah' => $juzPerluMurajaah,
        ]);
    }
}
