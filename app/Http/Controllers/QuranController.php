<?php

namespace App\Http\Controllers;

use App\Console\Commands\SyncQuranDataCommand;
use App\Models\AudioSurah;
use App\Models\BookmarkBacaan;
use App\Models\MasterAyat;
use App\Models\MasterSurah;
use Illuminate\Http\Request;

class QuranController extends Controller
{
    public function index(Request $request)
    {
        $query = MasterSurah::withCount('audioSurah')->orderBy('id_surah');

        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_surah', 'like', "%{$keyword}%")
                  ->orWhere('arti_surah', 'like', "%{$keyword}%")
                  ->orWhere('id_surah', $keyword);
            });
        }

        if ($request->filled('juz')) {
            $juz = (int) $request->input('juz');
            $query->where('juz_awal', '<=', $juz)
                  ->where('juz_akhir', '>=', $juz);
        }

        if ($request->filled('tempat')) {
            $query->where('tempat_turun', $request->input('tempat'));
        }

        $daftarSurah = $query->get();

        $terakhirBaca = null;
        if ($request->user()) {
            $terakhirBaca = BookmarkBacaan::with('surah')
                ->where('id_user', $request->user()->id)
                ->where('is_terakhir_baca', true)
                ->latest('updated_at')
                ->first();
        }

        return view('quran.index', compact('daftarSurah', 'terakhirBaca'));
    }

    public function show(Request $request, int $idSurah)
    {
        $surah = MasterSurah::findOrFail($idSurah);

        $jumlahTersimpan = MasterAyat::where('id_surah', $surah->id_surah)->count();
        $jumlahAudio = AudioSurah::where('id_surah', $surah->id_surah)->count();

        // Otomatis tarik ayat & daftar MP3 Syekh jika belum tersimpan di database lokal
        if ($jumlahTersimpan < $surah->jumlah_ayat || $jumlahAudio === 0) {
            (new SyncQuranDataCommand())->syncSingleSurah($surah->id_surah);
        }

        $daftarAyat = MasterAyat::where('id_surah', $surah->id_surah)
            ->orderBy('nomor_ayat')
            ->get();

        // Urutkan agar rekaman Ustadz Pesantren tampil di bagian atas, diikuti para Syekh
        $daftarAudio = AudioSurah::with('qari')
            ->where('id_surah', $surah->id_surah)
            ->get()
            ->filter(fn ($audio) => $audio->qari && $audio->qari->is_aktif)
            ->sortBy(fn ($audio) => ($audio->qari->kategori === 'Ustadz' ? '0_' : '1_') . $audio->qari->nama_qari)
            ->values();

        $semuaSurah = MasterSurah::orderBy('id_surah')->get(['id_surah', 'nama_surah', 'jumlah_ayat']);
        $surahSebelumnya = $idSurah > 1 ? MasterSurah::find($idSurah - 1) : null;
        $surahBerikutnya = $idSurah < 114 ? MasterSurah::find($idSurah + 1) : null;

        $bookmarkedAyat = [];
        if ($request->user()) {
            $bookmarkedAyat = BookmarkBacaan::where('id_user', $request->user()->id)
                ->where('id_surah', $surah->id_surah)
                ->pluck('nomor_ayat')
                ->toArray();
        }

        return view('quran.show', compact(
            'surah',
            'daftarAyat',
            'daftarAudio',
            'semuaSurah',
            'surahSebelumnya',
            'surahBerikutnya',
            'bookmarkedAyat'
        ));
    }

    public function simpanBookmark(Request $request)
    {
        $validated = $request->validate([
            'id_surah'   => 'required|integer|between:1,114|exists:master_surah,id_surah',
            'nomor_ayat' => 'required|integer|min:1',
            'catatan'    => 'nullable|string|max:255',
        ]);

        $userId = $request->user()->id;

        BookmarkBacaan::where('id_user', $userId)->update(['is_terakhir_baca' => false]);

        BookmarkBacaan::updateOrCreate(
            [
                'id_user'    => $userId,
                'id_surah'   => $validated['id_surah'],
                'nomor_ayat' => $validated['nomor_ayat'],
            ],
            [
                'catatan'          => $validated['catatan'] ?? 'Terakhir dibaca',
                'is_terakhir_baca' => true,
            ]
        );

        return back()->with('success', "Ayat {$validated['nomor_ayat']} berhasil ditandai sebagai terakhir dibaca.");
    }
}
