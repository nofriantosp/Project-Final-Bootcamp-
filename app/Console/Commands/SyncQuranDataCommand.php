<?php

namespace App\Console\Commands;

use App\Models\MasterQari;
use App\Models\MasterSurah;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class SyncQuranDataCommand extends Command
{
    protected $signature = 'quran:sync {--surah= : Nomor surah spesifik (1-114) yang ingin disinkronkan}';
    protected $description = 'Mengunduh dan menyimpan ayat Al-Qur\'an beserta MP3 bacaan berbagai Syekh ke database lokal MySQL';

    public function handle(): int
    {
        $targetSurah = $this->option('surah');
        $surahIds = $targetSurah ? [(int) $targetSurah] : range(1, 114);

        $this->info('Memulai sinkronisasi ayat dan audio MP3 Qari ke database lokal...');
        $bar = $this->output->createProgressBar(count($surahIds));
        $bar->start();

        foreach ($surahIds as $nomorSurah) {
            $surah = MasterSurah::find($nomorSurah);
            if (!$surah) {
                $bar->advance();
                continue;
            }

            $berhasil = $this->syncSingleSurah($nomorSurah);
            if (!$berhasil) {
                $this->newLine();
                $this->warn("Gagal mengunduh Surah ke-{$nomorSurah}. Silakan coba jalankan ulang.");
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info('Sinkronisasi ayat & daftar MP3 Syekh selesai!');

        return self::SUCCESS;
    }

    public function syncSingleSurah(int $nomorSurah): bool
    {
        try {
            $response = Http::timeout(20)->get("https://equran.id/api/v2/surat/{$nomorSurah}");

            if ($response->successful() && isset($response->json()['data'])) {
                $data = $response->json()['data'];

                // 1. Simpan Daftar Ayat
                if (isset($data['ayat'])) {
                    $rows = [];
                    foreach ($data['ayat'] as $item) {
                        $rows[] = [
                            'id_surah'      => $nomorSurah,
                            'nomor_ayat'    => $item['nomorAyat'],
                            'teks_arab'     => $item['teksArab'],
                            'teks_latin'    => $item['teksLatin'] ?? null,
                            'terjemahan_id' => $item['teksIndonesia'],
                        ];
                    }

                    DB::table('master_ayat')->upsert(
                        $rows,
                        ['id_surah', 'nomor_ayat'],
                        ['teks_arab', 'teks_latin', 'terjemahan_id']
                    );
                }

                // 2. Simpan MP3 Bacaan Berbagai Syekh (audioFull)
                if (isset($data['audioFull']) && is_array($data['audioFull'])) {
                    $namaDefault = [
                        '01' => 'Syekh Abdullah Al-Juhany',
                        '02' => 'Syekh Abdul Muhsin Al-Qasim',
                        '03' => 'Syekh Abdurrahman As-Sudais',
                        '04' => 'Syekh Ibrahim Al-Dossari',
                        '05' => 'Syekh Misyari Rasyid Al-Afasi',
                    ];

                    foreach ($data['audioFull'] as $kode => $mp3Url) {
                        if (empty($mp3Url)) {
                            continue;
                        }

                        $qari = MasterQari::firstOrCreate(
                            ['kode_qari' => (string) $kode],
                            [
                                'nama_qari'         => $namaDefault[$kode] ?? "Syekh Qari {$kode}",
                                'kategori'          => 'Syekh',
                                'asal_atau_riwayat' => 'Riwayat Hafs an Ashim',
                                'is_aktif'          => true,
                            ]
                        );

                        DB::table('audio_surah')->updateOrInsert(
                            [
                                'id_surah' => $nomorSurah,
                                'id_qari'  => $qari->id_qari,
                            ],
                            [
                                'sumber_audio'       => 'url',
                                'file_path_atau_url' => $mp3Url,
                                'updated_at'         => now(),
                                'created_at'         => now(),
                            ]
                        );
                    }
                }

                return true;
            }
        } catch (\Throwable $e) {
            return false;
        }

        return false;
    }
}
