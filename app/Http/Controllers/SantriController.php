<?php

namespace App\Http\Controllers;

use App\Models\Halaqah;
use App\Models\Santri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class SantriController extends Controller
{
    private function authorizePengelola(Request $request): void
    {
        $role = $request->user()?->role;
        if (!in_array($role, ['admin', 'musyrif'])) {
            abort(403, 'Hanya Admin atau Musyrif yang dapat mengelola data anggota santri.');
        }
    }

    private function getTabelWali(): ?string
    {
        if (Schema::hasTable('wali_santri')) {
            return 'wali_santri';
        }
        if (Schema::hasTable('wali')) {
            return 'wali';
        }
        return null;
    }

    /**
     * Mengisi otomatis kolom NOT NULL tanpa default value agar tidak memicu SQLSTATE 1364
     */
    private function fillRequiredColumns(string $table, array $data): array
    {
        try {
            foreach (Schema::getColumns($table) as $col) {
                $name = $col['name'];
                if (
                    !$col['nullable'] &&
                    $col['default'] === null &&
                    !$col['auto_increment'] &&
                    !array_key_exists($name, $data)
                ) {
                    $type = strtolower($col['type_name'] ?? '');
                    $data[$name] = match (true) {
                        str_contains($type, 'int'),
                        str_contains($type, 'decimal'),
                        str_contains($type, 'float'),
                        str_contains($type, 'double') => 0,
                        str_contains($type, 'year') => (int) date('Y'),
                        $type === 'date' => now()->toDateString(),
                        str_contains($type, 'time'),
                        str_contains($type, 'date') => now()->toDateTimeString(),
                        default => '-',
                    };
                }
            }
        } catch (\Throwable $e) {
            // Abaikan jika driver tidak mendukung pembacaan metadata kolom
        }

        return $data;
    }

    /**
     * Daftar Anggota Santri + Filter & Statistik
     */
    public function index(Request $request)
    {
        $this->authorizePengelola($request);

        $query = Santri::with('halaqah')->orderByRaw('COALESCE(nama_lengkap, nama_santri) ASC');

        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_lengkap', 'like', "%{$keyword}%")
                  ->orWhere('nama_santri', 'like', "%{$keyword}%")
                  ->orWhere('nis', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('id_halaqah')) {
            $query->where('id_halaqah', $request->input('id_halaqah'));
        }

        if ($request->filled('jk')) {
            $query->where('jenis_kelamin', $request->input('jk'));
        }

        if ($request->filled('status')) {
            $query->where('status_aktif', $request->input('status') === 'aktif');
        }

        $daftarSantri = $query->paginate(20)->withQueryString();
        $daftarHalaqah = Halaqah::orderBy('nama_halaqah')->get();

        $tabelWali = $this->getTabelWali();
        $waliMap = $tabelWali
            ? DB::table($tabelWali)->pluck('nama_lengkap', 'id_wali')->toArray()
            : [];

        $musyrifMap = Schema::hasTable('musyrif')
            ? DB::table('musyrif')->pluck('nama_musyrif', 'id_musyrif')->toArray()
            : [];

        $statistik = [
            'total_aktif' => Santri::where('status_aktif', true)->count(),
            'putra'       => Santri::where('status_aktif', true)->where('jenis_kelamin', 'L')->count(),
            'putri'       => Santri::where('status_aktif', true)->where('jenis_kelamin', 'P')->count(),
            'nonaktif'    => Santri::where('status_aktif', false)->count(),
        ];

        return view('santri.index', compact(
            'daftarSantri',
            'daftarHalaqah',
            'waliMap',
            'musyrifMap',
            'statistik'
        ));
    }

    /**
     * Form Penambahan Anggota Santri Baru
     */
    public function create(Request $request)
    {
        $this->authorizePengelola($request);

        $daftarHalaqah = Halaqah::orderBy('nama_halaqah')->get();

        $tabelWali = $this->getTabelWali();
        $daftarWali = $tabelWali
            ? DB::table($tabelWali)->orderBy('nama_lengkap')->get()
            : collect();

        $daftarMusyrif = Schema::hasTable('musyrif')
            ? DB::table('musyrif')->orderBy('nama_musyrif')->get()
            : collect();

        $urutanBerikutnya = (Santri::max('id_santri') ?? 0) + 1;
        $saranNis = date('Y') . str_pad((string) $urutanBerikutnya, 4, '0', STR_PAD_LEFT);

        return view('santri.create', compact(
            'daftarHalaqah',
            'daftarWali',
            'daftarMusyrif',
            'saranNis'
        ));
    }

    /**
     * Simpan Data Anggota Santri Baru
     */
    public function store(Request $request)
    {
        $this->authorizePengelola($request);

        $validated = $request->validate([
            'nis'               => 'required|string|max:30|unique:santri,nis',
            'nama_santri'       => 'required|string|max:150',
            'jenis_kelamin'     => 'required|in:L,P',
            'tanggal_lahir'     => 'nullable|date',
            'alamat'            => 'nullable|string|max:500',
            'angkatan'          => 'nullable|integer|min:2000|max:2099',
            'id_halaqah'        => 'nullable|integer|exists:halaqah,id_halaqah',
            'id_musyrif'        => 'nullable|integer',
            'id_wali'           => 'nullable|integer',
            'target_juz'        => 'required|integer|between:1,30',
            'buat_wali_baru'    => 'nullable|boolean',
            'nama_wali_baru'    => 'required_if:buat_wali_baru,1|nullable|string|max:150',
            'wa_wali_baru'      => 'required_if:buat_wali_baru,1|nullable|string|max:25',
        ], [
            'nis.unique'                 => 'Nomor Induk Santri (NIS) sudah terdaftar.',
            'nama_wali_baru.required_if' => 'Nama lengkap Wali Santri wajib diisi jika membuat data wali baru.',
            'wa_wali_baru.required_if'   => 'Nomor WhatsApp Wali wajib diisi jika membuat data wali baru.',
        ]);

        DB::transaction(function () use ($request, $validated) {
            $idWali = $validated['id_wali'] ?? null;
            $tabelWali = $this->getTabelWali();

            if ($request->boolean('buat_wali_baru') && $tabelWali) {
                $waliData = [
                    'nama_lengkap' => $validated['nama_wali_baru'],
                ];
                if (Schema::hasColumn($tabelWali, 'no_whatsapp')) {
                    $waliData['no_whatsapp'] = $validated['wa_wali_baru'];
                } elseif (Schema::hasColumn($tabelWali, 'no_hp')) {
                    $waliData['no_hp'] = $validated['wa_wali_baru'];
                }
                if (Schema::hasColumn($tabelWali, 'created_at')) {
                    $waliData['created_at'] = now();
                    $waliData['updated_at'] = now();
                }

                $waliData = $this->fillRequiredColumns($tabelWali, $waliData);
                $idWali = DB::table($tabelWali)->insertGetId($waliData);
            }

            $santri = Santri::create([
                'nis'           => $validated['nis'],
                'nama_lengkap'  => $validated['nama_santri'],
                'nama_santri'   => $validated['nama_santri'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'alamat'        => $validated['alamat'] ?? null,
                'angkatan'      => $validated['angkatan'] ?? date('Y'),
                'id_halaqah'    => $validated['id_halaqah'] ?? null,
                'id_musyrif'    => $validated['id_musyrif'] ?? null,
                'id_wali'       => $idWali,
                'target_juz'    => $validated['target_juz'],
                'status_aktif'  => true,
            ]);

            $this->syncPivotRelasi($santri, $validated['id_halaqah'] ?? null, $idWali);
        });

        return redirect()
            ->route('santri.index')
            ->with('success', "Anggota santri baru ({$validated['nama_santri']} - NIS: {$validated['nis']}) berhasil ditambahkan.");
    }

    /**
     * Form Edit Data Santri
     */
    public function edit(Request $request, int $idSantri)
    {
        $this->authorizePengelola($request);

        $santri = Santri::findOrFail($idSantri);
        $daftarHalaqah = Halaqah::orderBy('nama_halaqah')->get();

        $tabelWali = $this->getTabelWali();
        $daftarWali = $tabelWali
            ? DB::table($tabelWali)->orderBy('nama_lengkap')->get()
            : collect();

        $daftarMusyrif = Schema::hasTable('musyrif')
            ? DB::table('musyrif')->orderBy('nama_musyrif')->get()
            : collect();

        return view('santri.edit', compact(
            'santri',
            'daftarHalaqah',
            'daftarWali',
            'daftarMusyrif'
        ));
    }

    /**
     * Update Data Santri
     */
    public function update(Request $request, int $idSantri)
    {
        $this->authorizePengelola($request);

        $santri = Santri::findOrFail($idSantri);

        $validated = $request->validate([
            'nis'           => ['required', 'string', 'max:30', Rule::unique('santri', 'nis')->ignore($santri->id_santri, 'id_santri')],
            'nama_santri'   => 'required|string|max:150',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'alamat'        => 'nullable|string|max:500',
            'angkatan'      => 'nullable|integer|min:2000|max:2099',
            'id_halaqah'    => 'nullable|integer|exists:halaqah,id_halaqah',
            'id_musyrif'    => 'nullable|integer',
            'id_wali'       => 'nullable|integer',
            'target_juz'    => 'required|integer|between:1,30',
            'status_aktif'  => 'required|boolean',
        ]);

        $validated['nama_lengkap'] = $validated['nama_santri'];
        $santri->update($validated);

        $this->syncPivotRelasi($santri, $validated['id_halaqah'] ?? null, $validated['id_wali'] ?? null);

        return redirect()
            ->route('santri.index')
            ->with('success', "Data santri {$santri->nama_santri} berhasil diperbarui.");
    }

    /**
     * Hapus Anggota Santri
     */
    public function destroy(Request $request, int $idSantri)
    {
        $this->authorizePengelola($request);

        $santri = Santri::findOrFail($idSantri);
        $nama = $santri->nama_santri;
        $santri->delete();

        return redirect()
            ->route('santri.index')
            ->with('success', "Data santri {$nama} telah dihapus.");
    }

    /**
     * Tambah Kelompok Halaqah Baru Secara Cepat
     */
   /**
     * Tambah Kelompok Halaqah Baru Secara Cepat
     */
    public function storeHalaqah(Request $request)
    {
        $this->authorizePengelola($request);

        $validated = $request->validate([
            'nama_halaqah'   => 'required|string|max:120',
            'jadwal_setoran' => 'nullable|string|max:100',
        ]);

        $idMusyrif = null;
        if (Schema::hasTable('musyrif') && Schema::hasColumn('musyrif', 'id_user')) {
            $idMusyrif = DB::table('musyrif')
                ->where('id_user', $request->user()->id)
                ->value('id_musyrif');
        }

        $halaqahData = [
            'nama_halaqah' => $validated['nama_halaqah'],
        ];

        // Sesuaikan dengan nama kolom jadwal yang ada pada tabel halaqah
        foreach (['jadwal_setoran', 'jadwal', 'waktu_setoran', 'waktu_halaqah', 'keterangan'] as $kolomJadwal) {
            if (Schema::hasColumn('halaqah', $kolomJadwal)) {
                $halaqahData[$kolomJadwal] = $validated['jadwal_setoran'] ?? null;
                break;
            }
        }

        if ($idMusyrif && Schema::hasColumn('halaqah', 'id_musyrif')) {
            $halaqahData['id_musyrif'] = $idMusyrif;
        }
        if (Schema::hasColumn('halaqah', 'tahun_ajaran')) {
            $halaqahData['tahun_ajaran'] = date('Y') . '/' . (date('Y') + 1);
        }
        if (Schema::hasColumn('halaqah', 'status_aktif')) {
            $halaqahData['status_aktif'] = true;
        }
        if (Schema::hasColumn('halaqah', 'created_at')) {
            $halaqahData['created_at'] = now();
            $halaqahData['updated_at'] = now();
        }

        $halaqahData = $this->fillRequiredColumns('halaqah', $halaqahData);
        DB::table('halaqah')->insert($halaqahData);

        return back()->with('success', "Kelompok halaqah '{$validated['nama_halaqah']}' berhasil ditambahkan.");
    }

    /**
     * Sinkronisasi ke tabel pivot anggota_halaqah & relasi_wali_santri jika tersedia
     */
    private function syncPivotRelasi(Santri $santri, ?int $idHalaqah, ?int $idWali): void
    {
        if ($idHalaqah && Schema::hasTable('anggota_halaqah')) {
            $pivotHalaqah = [];
            if (Schema::hasColumn('anggota_halaqah', 'tanggal_masuk')) {
                $pivotHalaqah['tanggal_masuk'] = now()->toDateString();
            }
            if (Schema::hasColumn('anggota_halaqah', 'tanggal_bergabung')) {
                $pivotHalaqah['tanggal_bergabung'] = now()->toDateString();
            }
            if (Schema::hasColumn('anggota_halaqah', 'status_anggota')) {
                $pivotHalaqah['status_anggota'] = 'aktif';
            }
            if (Schema::hasColumn('anggota_halaqah', 'created_at')) {
                $pivotHalaqah['created_at'] = now();
                $pivotHalaqah['updated_at'] = now();
            }

            $fullRow = $this->fillRequiredColumns('anggota_halaqah', array_merge([
                'id_halaqah' => $idHalaqah,
                'id_santri'  => $santri->id_santri,
            ], $pivotHalaqah));

            unset($fullRow['id_halaqah'], $fullRow['id_santri']);

            DB::table('anggota_halaqah')->updateOrInsert(
                [
                    'id_halaqah' => $idHalaqah,
                    'id_santri'  => $santri->id_santri,
                ],
                $fullRow
            );
        }

        if ($idWali && Schema::hasTable('relasi_wali_santri')) {
            $pivotWali = [
                'hak_akses'       => 'utama',
                'terima_notif_wa' => true,
            ];
            if (Schema::hasColumn('relasi_wali_santri', 'created_at')) {
                $pivotWali['created_at'] = now();
                $pivotWali['updated_at'] = now();
            }

            $fullWaliRow = $this->fillRequiredColumns('relasi_wali_santri', array_merge([
                'id_wali'   => $idWali,
                'id_santri' => $santri->id_santri,
            ], $pivotWali));

            unset($fullWaliRow['id_wali'], $fullWaliRow['id_santri']);

            DB::table('relasi_wali_santri')->updateOrInsert(
                [
                    'id_wali'   => $idWali,
                    'id_santri' => $santri->id_santri,
                ],
                $fullWaliRow
            );
        }
    }
}