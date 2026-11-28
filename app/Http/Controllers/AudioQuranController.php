<?php

namespace App\Http\Controllers;

use App\Models\AudioSurah;
use App\Models\MasterQari;
use App\Models\MasterSurah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AudioQuranController extends Controller
{
    private function authorizePengelola(Request $request): void
    {
        $role = $request->user()?->role;
        if (!in_array($role, ['admin', 'musyrif'])) {
            abort(403, 'Hanya Admin atau Musyrif yang dapat mengelola rekaman MP3 Al-Qur\'an.');
        }
    }

    /**
     * Halaman Kelola Qari (Syekh / Ustadz) & Upload MP3 Per Surah
     */
    public function index(Request $request)
    {
        $this->authorizePengelola($request);

        $daftarQari = MasterQari::orderByRaw("FIELD(kategori, 'Ustadz', 'Syekh')")
            ->orderBy('nama_qari')
            ->get();

        $daftarSurah = MasterSurah::orderBy('id_surah')->get();

        $daftarAudio = AudioSurah::with(['surah', 'qari'])
            ->when($request->filled('id_qari'), fn ($q) => $q->where('id_qari', $request->input('id_qari')))
            ->when($request->filled('id_surah'), fn ($q) => $q->where('id_surah', $request->input('id_surah')))
            ->orderBy('id_surah')
            ->paginate(20)
            ->withQueryString();

        return view('quran.audio_manager', compact('daftarQari', 'daftarSurah', 'daftarAudio'));
    }

    /**
     * Menambahkan Profil Ustadz Pesantren atau Syekh Baru
     */
    public function storeQari(Request $request)
    {
        $this->authorizePengelola($request);

        $validated = $request->validate([
            'nama_qari'         => 'required|string|max:150',
            'kategori'          => 'required|in:Syekh,Ustadz',
            'asal_atau_riwayat' => 'nullable|string|max:150',
        ]);

        MasterQari::create([
            'kode_qari'         => Str::slug($validated['nama_qari']) . '-' . Str::random(4),
            'nama_qari'         => $validated['nama_qari'],
            'kategori'          => $validated['kategori'],
            'asal_atau_riwayat' => $validated['asal_atau_riwayat'] ?? 'Riwayat Hafs an Ashim',
            'is_aktif'          => true,
        ]);

        return back()->with('success', "Profil {$validated['kategori']} ({$validated['nama_qari']}) berhasil ditambahkan.");
    }

    /**
     * Upload File MP3 Lokal Ustadz atau Simpan Tautan MP3 Eksternal untuk Surah Tertentu
     */
    public function storeAudio(Request $request)
    {
        $this->authorizePengelola($request);

        $validated = $request->validate([
            'id_surah'     => 'required|integer|between:1,114|exists:master_surah,id_surah',
            'id_qari'      => 'required|exists:master_qari,id_qari',
            'sumber_audio' => 'required|in:lokal,url',
            'file_mp3'     => 'required_if:sumber_audio,lokal|nullable|file|mimes:mp3,mpeg,mpga,wav,ogg|max:51200',
            'url_mp3'      => 'required_if:sumber_audio,url|nullable|url|max:500',
        ], [
            'file_mp3.required_if' => 'Silakan pilih file MP3 bacaan terlebih dahulu.',
            'file_mp3.mimes'       => 'Format file harus berupa MP3 / WAV / OGG.',
            'file_mp3.max'         => 'Ukuran file maksimal 50 MB.',
            'url_mp3.required_if'  => 'Silakan masukkan tautan URL file MP3 yang valid.',
        ]);

        // Hapus file MP3 lama jika menimpa surah & qari yang sama
        $existing = AudioSurah::where('id_surah', $validated['id_surah'])
            ->where('id_qari', $validated['id_qari'])
            ->first();

        if ($existing && $existing->sumber_audio === 'lokal') {
            Storage::disk('public')->delete($existing->file_path_atau_url);
        }

        if ($validated['sumber_audio'] === 'lokal') {
            $file = $request->file('file_mp3');
            $namaFile = sprintf(
                'surah-%03d-qari-%d-%s.%s',
                $validated['id_surah'],
                $validated['id_qari'],
                time(),
                $file->getClientOriginalExtension()
            );
            $path = $file->storeAs('audio_quran', $namaFile, 'public');
            $ukuranKb = (int) round($file->getSize() / 1024);

            AudioSurah::updateOrCreate(
                [
                    'id_surah' => $validated['id_surah'],
                    'id_qari'  => $validated['id_qari'],
                ],
                [
                    'sumber_audio'       => 'lokal',
                    'file_path_atau_url' => $path,
                    'ukuran_file_kb'     => $ukuranKb,
                ]
            );
        } else {
            AudioSurah::updateOrCreate(
                [
                    'id_surah' => $validated['id_surah'],
                    'id_qari'  => $validated['id_qari'],
                ],
                [
                    'sumber_audio'       => 'url',
                    'file_path_atau_url' => $validated['url_mp3'],
                    'ukuran_file_kb'     => null,
                ]
            );
        }

        return back()->with('success', 'Audio MP3 surah berhasil disimpan dan siap diputar.');
    }

    /**
     * Menghapus Audio MP3 Surah
     */
    public function destroyAudio(Request $request, int $idAudio)
    {
        $this->authorizePengelola($request);

        $audio = AudioSurah::findOrFail($idAudio);
        if ($audio->sumber_audio === 'lokal') {
            Storage::disk('public')->delete($audio->file_path_atau_url);
        }
        $audio->delete();

        return back()->with('success', 'Audio MP3 berhasil dihapus.');
    }
}
