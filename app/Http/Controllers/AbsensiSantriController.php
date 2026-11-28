<?php

namespace App\Http\Controllers;

use App\Models\AbsensiSantri;
use App\Models\Halaqah;
use App\Models\Santri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AbsensiSantriController extends Controller
{
    private array $daftarSesi = ['Subuh', 'Dzuhur', 'Ashar', 'Maghrib', 'Isya'];

    private function authorizePengelola(Request $request): void
    {
        $role = $request->user()?->role;
        if (!in_array($role, ['admin', 'musyrif'])) {
            abort(403, 'Hanya Admin atau Musyrif yang dapat mengakses pencatatan absensi santri.');
        }
    }

    /**
     * Halaman Input Absensi Harian Per Sesi Halaqah
     */
    public function index(Request $request)
    {
        $this->authorizePengelola($request);

        $tanggal = $request->input('tanggal', now()->toDateString());
        $sesi = in_array($request->input('sesi'), $this->daftarSesi)
            ? $request->input('sesi')
            : 'Subuh';
        $idHalaqah = $request->input('id_halaqah');
        $keyword = trim((string) $request->input('q', ''));

        $querySantri = Santri::with('halaqah')
            ->where('status_aktif', true)
            ->orderBy('nama_santri');

        if (!empty($idHalaqah)) {
            $querySantri->where('id_halaqah', $idHalaqah);
        }

        if ($keyword !== '') {
            $querySantri->where(function ($q) use ($keyword) {
                $q->where('nama_santri', 'like', "%{$keyword}%")
                  ->orWhere('nis', 'like', "%{$keyword}%");
            });
        }

        $daftarSantri = $querySantri->get();

        // Ambil data absensi yang sudah tersimpan pada tanggal & sesi terpilih
        $absensiTersimpan = AbsensiSantri::whereDate('tanggal_absensi', $tanggal)
            ->where('sesi_halaqah', $sesi)
            ->get()
            ->keyBy('id_santri');

        $daftarHalaqah = Halaqah::orderBy('nama_halaqah')->get();
        $daftarSesi = $this->daftarSesi;

        // Ringkasan kehadiran pada tanggal & sesi ini
        $ringkasan = [
            'Hadir' => $absensiTersimpan->where('status_kehadiran', 'Hadir')->count(),
            'Izin'  => $absensiTersimpan->where('status_kehadiran', 'Izin')->count(),
            'Sakit' => $absensiTersimpan->where('status_kehadiran', 'Sakit')->count(),
            'Alpa'  => $absensiTersimpan->where('status_kehadiran', 'Alpa')->count(),
            'sudah_dicatat' => $absensiTersimpan->isNotEmpty(),
        ];

        return view('absensi.index', compact(
            'daftarSantri',
            'absensiTersimpan',
            'daftarHalaqah',
            'daftarSesi',
            'tanggal',
            'sesi',
            'idHalaqah',
            'keyword',
            'ringkasan'
        ));
    }

    /**
     * Simpan Absensi Massal Santri untuk Tanggal & Sesi Terpilih
     */
    public function store(Request $request)
    {
        $this->authorizePengelola($request);

        $validated = $request->validate([
            'tanggal_absensi'         => 'required|date',
            'sesi_halaqah'            => 'required|string|in:Subuh,Dzuhur,Ashar,Maghrib,Isya',
            'absensi'                 => 'required|array|min:1',
            'absensi.*.status'        => 'required|in:Hadir,Izin,Sakit,Alpa',
            'absensi.*.keterangan'    => 'nullable|string|max:255',
        ], [
            'absensi.required' => 'Tidak ada data santri yang dikirim untuk dicatat absensinya.',
        ]);

        // Cari id_musyrif jika user saat ini terdaftar pada tabel musyrif
        $idMusyrif = null;
        if (Schema::hasTable('musyrif') && Schema::hasColumn('musyrif', 'id_user')) {
            $idMusyrif = DB::table('musyrif')
                ->where('id_user', $request->user()->id)
                ->value('id_musyrif');
        }

        $userId = $request->user()->id;
        $jumlahTersimpan = 0;

        foreach ($validated['absensi'] as $idSantri => $item) {
            AbsensiSantri::updateOrCreate(
                [
                    'id_santri'       => (int) $idSantri,
                    'tanggal_absensi' => $validated['tanggal_absensi'],
                    'sesi_halaqah'    => $validated['sesi_halaqah'],
                ],
                [
                    'id_musyrif'       => $idMusyrif,
                    'status_kehadiran' => $item['status'],
                    'keterangan'       => $item['keterangan'] ?? null,
                    'dicatat_oleh'     => $userId,
                ]
            );
            $jumlahTersimpan++;
        }

        return back()->with(
            'success',
            "Absensi {$jumlahTersimpan} santri untuk sesi {$validated['sesi_halaqah']} ({$validated['tanggal_absensi']}) berhasil disimpan."
        );
    }

    /**
     * Laporan Rekapitulasi Absensi Bulanan Per Santri
     */
    public function rekap(Request $request)
    {
        $this->authorizePengelola($request);

        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', now()->year);
        $idHalaqah = $request->input('id_halaqah');

        $daftarSantri = Santri::with('halaqah')
            ->where('status_aktif', true)
            ->when($idHalaqah, fn ($q) => $q->where('id_halaqah', $idHalaqah))
            ->orderBy('nama_santri')
            ->get();

        $rekapQuery = AbsensiSantri::select(
                'id_santri',
                DB::raw("SUM(CASE WHEN status_kehadiran = 'Hadir' THEN 1 ELSE 0 END) as total_hadir"),
                DB::raw("SUM(CASE WHEN status_kehadiran = 'Izin' THEN 1 ELSE 0 END) as total_izin"),
                DB::raw("SUM(CASE WHEN status_kehadiran = 'Sakit' THEN 1 ELSE 0 END) as total_sakit"),
                DB::raw("SUM(CASE WHEN status_kehadiran = 'Alpa' THEN 1 ELSE 0 END) as total_alpa"),
                DB::raw('COUNT(*) as total_pertemuan')
            )
            ->whereMonth('tanggal_absensi', $bulan)
            ->whereYear('tanggal_absensi', $tahun)
            ->groupBy('id_santri')
            ->get()
            ->keyBy('id_santri');

        $daftarHalaqah = Halaqah::orderBy('nama_halaqah')->get();

        return view('absensi.rekap', compact(
            'daftarSantri',
            'rekapQuery',
            'daftarHalaqah',
            'bulan',
            'tahun',
            'idHalaqah'
        ));
    }

    /**
     * Unduh Rekap Absensi Bulanan dalam Format CSV (Excel)
     */
    public function exportCsv(Request $request)
    {
        $this->authorizePengelola($request);

        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', now()->year);
        $idHalaqah = $request->input('id_halaqah');

        $daftarSantri = Santri::with('halaqah')
            ->where('status_aktif', true)
            ->when($idHalaqah, fn ($q) => $q->where('id_halaqah', $idHalaqah))
            ->orderBy('nama_santri')
            ->get();

        $rekapQuery = AbsensiSantri::select(
                'id_santri',
                DB::raw("SUM(CASE WHEN status_kehadiran = 'Hadir' THEN 1 ELSE 0 END) as total_hadir"),
                DB::raw("SUM(CASE WHEN status_kehadiran = 'Izin' THEN 1 ELSE 0 END) as total_izin"),
                DB::raw("SUM(CASE WHEN status_kehadiran = 'Sakit' THEN 1 ELSE 0 END) as total_sakit"),
                DB::raw("SUM(CASE WHEN status_kehadiran = 'Alpa' THEN 1 ELSE 0 END) as total_alpa"),
                DB::raw('COUNT(*) as total_pertemuan')
            )
            ->whereMonth('tanggal_absensi', $bulan)
            ->whereYear('tanggal_absensi', $tahun)
            ->groupBy('id_santri')
            ->get()
            ->keyBy('id_santri');

        $namaFile = sprintf('rekap-absensi-tahfizh-%04d-%02d.csv', $tahun, $bulan);

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $namaFile . '"',
        ];

        $callback = function () use ($daftarSantri, $rekapQuery) {
            $handle = fopen('php://output', 'w');
            // BOM UTF-8 agar terbaca rapi di Microsoft Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['No', 'NIS', 'Nama Santri', 'L/P', 'Halaqah', 'Hadir', 'Izin', 'Sakit', 'Alpa', 'Total Sesi', 'Persentase Hadir (%)']);

            foreach ($daftarSantri as $idx => $santri) {
                $r = $rekapQuery->get($santri->id_santri);
                $hadir = (int) ($r->total_hadir ?? 0);
                $izin  = (int) ($r->total_izin ?? 0);
                $sakit = (int) ($r->total_sakit ?? 0);
                $alpa  = (int) ($r->total_alpa ?? 0);
                $total = (int) ($r->total_pertemuan ?? 0);
                $persen = $total > 0 ? round(($hadir / $total) * 100, 1) : 0;

                fputcsv($handle, [
                    $idx + 1,
                    $santri->nis,
                    $santri->nama_santri,
                    $santri->jenis_kelamin,
                    $santri->halaqah->nama_halaqah ?? '-',
                    $hadir,
                    $izin,
                    $sakit,
                    $alpa,
                    $total,
                    $persen . '%',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}