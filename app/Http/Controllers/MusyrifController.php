<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class MusyrifController extends Controller
{
   private function authorizePengelola(Request $request): void
    {
        $user = $request->user();
        if (!$user) {
            abort(403, 'Silakan login terlebih dahulu.');
        }

        // Cek role/level tanpa membedakan huruf besar-kecil
        $role = strtolower((string) ($user->role ?? $user->level ?? $user->hak_akses ?? ''));

        // Cek juga apakah akun ini terdaftar di tabel musyrif
        $isMusyrifTerdaftar = Schema::hasTable('musyrif')
            && Schema::hasColumn('musyrif', 'id_user')
            && DB::table('musyrif')->where('id_user', $user->id)->exists();

        if (!in_array($role, ['admin', 'musyrif', 'superadmin', 'pengurus']) && !$isMusyrifTerdaftar) {
            abort(403, 'Hanya Admin atau Musyrif yang dapat mengelola data Musyrif & Halaqah.');
        }
    }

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
            // Abaikan jika metadata tidak tersedia
        }

        return $data;
    }

    /**
     * Sinkronkan id_musyrif pada tabel santri yang berada di dalam halaqah terkait
     */
    private function syncMusyrifKeSantri(int $idHalaqah, ?int $idMusyrif): void
    {
        if (!Schema::hasTable('santri') || !Schema::hasColumn('santri', 'id_musyrif')) {
            return;
        }

        $santriIds = [];

        if (Schema::hasColumn('santri', 'id_halaqah')) {
            $santriIds = DB::table('santri')
                ->where('id_halaqah', $idHalaqah)
                ->pluck('id_santri')
                ->toArray();
        }

        if (Schema::hasTable('anggota_halaqah')) {
            $pivotIds = DB::table('anggota_halaqah')
                ->where('id_halaqah', $idHalaqah)
                ->pluck('id_santri')
                ->toArray();
            $santriIds = array_unique(array_merge($santriIds, $pivotIds));
        }

        if (!empty($santriIds)) {
            DB::table('santri')
                ->whereIn('id_santri', $santriIds)
                ->update(['id_musyrif' => $idMusyrif]);
        }
    }

    /**
     * Halaman Utama: Daftar Musyrif & Daftar Kelompok Halaqah
     */
    public function index(Request $request)
    {
        $this->authorizePengelola($request);

        $keyword = trim((string) $request->input('q', ''));

        $query = DB::table('musyrif')
            ->leftJoin('users', 'musyrif.id_user', '=', 'users.id')
            ->select('musyrif.*', 'users.email as email_akun');

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('musyrif.nama_musyrif', 'like', "%{$keyword}%")
                  ->orWhere('users.email', 'like', "%{$keyword}%");
            });
        }

        $daftarMusyrif = $query->orderBy('musyrif.nama_musyrif')->paginate(15)->withQueryString();
        $semuaMusyrif = DB::table('musyrif')->orderBy('nama_musyrif')->get();

        // Daftar Halaqah beserta nama Musyrif pembimbingnya
        $daftarHalaqah = Schema::hasTable('halaqah')
            ? DB::table('halaqah')
                ->leftJoin('musyrif', 'halaqah.id_musyrif', '=', 'musyrif.id_musyrif')
                ->select('halaqah.*', 'musyrif.nama_musyrif')
                ->orderBy('halaqah.nama_halaqah')
                ->get()
            : collect();

        // Kelompokkan daftar halaqah berdasarkan id_musyrif
        $halaqahPerMusyrif = $daftarHalaqah->whereNotNull('id_musyrif')->groupBy('id_musyrif');

        // Hitung jumlah santri per halaqah
        $jumlahSantriMap = [];
        if (Schema::hasTable('anggota_halaqah')) {
            $jumlahSantriMap = DB::table('anggota_halaqah')
                ->select('id_halaqah', DB::raw('COUNT(*) as total'))
                ->groupBy('id_halaqah')
                ->pluck('total', 'id_halaqah')
                ->toArray();
        } elseif (Schema::hasTable('santri') && Schema::hasColumn('santri', 'id_halaqah')) {
            $jumlahSantriMap = DB::table('santri')
                ->whereNotNull('id_halaqah')
                ->select('id_halaqah', DB::raw('COUNT(*) as total'))
                ->groupBy('id_halaqah')
                ->pluck('total', 'id_halaqah')
                ->toArray();
        }

        return view('musyrif.index', compact(
            'daftarMusyrif',
            'semuaMusyrif',
            'daftarHalaqah',
            'halaqahPerMusyrif',
            'jumlahSantriMap',
            'keyword'
        ));
    }

    /**
     * Form Tambah Musyrif Baru
     */
    public function create(Request $request)
    {
        $this->authorizePengelola($request);

        $daftarHalaqah = Schema::hasTable('halaqah')
            ? DB::table('halaqah')
                ->leftJoin('musyrif', 'halaqah.id_musyrif', '=', 'musyrif.id_musyrif')
                ->select('halaqah.*', 'musyrif.nama_musyrif as nama_pembimbing_saat_ini')
                ->orderBy('halaqah.nama_halaqah')
                ->get()
            : collect();

        return view('musyrif.create', compact('daftarHalaqah'));
    }

    /**
     * Simpan Data Musyrif & Hubungkan ke Halaqah Terpilih
     */
    public function store(Request $request)
    {
        $this->authorizePengelola($request);

        $validated = $request->validate([
            'nama_musyrif'        => 'required|string|max:150',
            'nip'                 => 'nullable|string|max:50',
            'spesialisasi_qiraah' => 'nullable|string|max:100',
            'jenis_kelamin'       => 'required|in:L,P',
            'no_hp'               => 'nullable|string|max:25',
            'hafalan_juz'         => 'nullable|integer|min:1|max:30',
            'alamat'              => 'nullable|string|max:500',
            'email'               => 'required|email|max:150|unique:users,email',
            'password'            => 'required|string|min:6|confirmed',
            'halaqah_ids'         => 'nullable|array',
            'halaqah_ids.*'       => 'integer|exists:halaqah,id_halaqah',
        ], [
            'email.unique'       => 'Email tersebut sudah digunakan oleh akun lain.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min'       => 'Password minimal 6 karakter.',
        ]);

        DB::transaction(function () use ($validated) {
            $userData = [
                'name'     => $validated['nama_musyrif'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role'     => 'musyrif',
            ];

            if (Schema::hasColumn('users', 'created_at')) {
                $userData['created_at'] = now();
                $userData['updated_at'] = now();
            }

            $userData = $this->fillRequiredColumns('users', $userData);
            $idUser = DB::table('users')->insertGetId($userData);

            $musyrifData = [
                'nama_musyrif' => $validated['nama_musyrif'],
            ];

            if (Schema::hasColumn('musyrif', 'id_user')) {
                $musyrifData['id_user'] = $idUser;
            }
            if (Schema::hasColumn('musyrif', 'nama_lengkap')) {
                $musyrifData['nama_lengkap'] = $validated['nama_musyrif'];
            }
            if (Schema::hasColumn('musyrif', 'jenis_kelamin')) {
                $musyrifData['jenis_kelamin'] = $validated['jenis_kelamin'];
            }
            if (Schema::hasColumn('musyrif', 'spesialisasi_qiraah')) {
                $musyrifData['spesialisasi_qiraah'] = $validated['spesialisasi_qiraah'] ?? 'Hafs \'an \'Ashim';
            }
            if (Schema::hasColumn('musyrif', 'alamat')) {
                $musyrifData['alamat'] = $validated['alamat'] ?? null;
            }
            if (Schema::hasColumn('musyrif', 'status_aktif')) {
                $musyrifData['status_aktif'] = true;
            }

            foreach (['nip', 'kode_musyrif', 'nik'] as $colNip) {
                if (Schema::hasColumn('musyrif', $colNip)) {
                    $musyrifData[$colNip] = $validated['nip'] ?? null;
                    break;
                }
            }

            foreach (['no_hp', 'no_whatsapp', 'telepon', 'no_telp'] as $colHp) {
                if (Schema::hasColumn('musyrif', $colHp)) {
                    $musyrifData[$colHp] = $validated['no_hp'] ?? null;
                    break;
                }
            }

            foreach (['hafalan_juz', 'jumlah_hafalan', 'total_juz'] as $colJuz) {
                if (Schema::hasColumn('musyrif', $colJuz)) {
                    $musyrifData[$colJuz] = $validated['hafalan_juz'] ?? 30;
                    break;
                }
            }

            if (Schema::hasColumn('musyrif', 'created_at')) {
                $musyrifData['created_at'] = now();
                $musyrifData['updated_at'] = now();
            }

            $musyrifData = $this->fillRequiredColumns('musyrif', $musyrifData);
            $idMusyrif = DB::table('musyrif')->insertGetId($musyrifData);

            // Hubungkan Halaqah yang dicentang ke Musyrif baru
            if (!empty($validated['halaqah_ids']) && Schema::hasTable('halaqah') && Schema::hasColumn('halaqah', 'id_musyrif')) {
                DB::table('halaqah')
                    ->whereIn('id_halaqah', $validated['halaqah_ids'])
                    ->update(['id_musyrif' => $idMusyrif]);

                foreach ($validated['halaqah_ids'] as $idHalaqah) {
                    $this->syncMusyrifKeSantri((int) $idHalaqah, $idMusyrif);
                }
            }
        });

        return redirect()
            ->route('musyrif.index')
            ->with('success', "Musyrif {$validated['nama_musyrif']} dan akun login ({$validated['email']}) berhasil ditambahkan.");
    }

    /**
     * Form Edit Musyrif & Halaqah Binaan
     */
    public function edit(Request $request, int $id)
    {
        $this->authorizePengelola($request);

        $musyrif = DB::table('musyrif')
            ->leftJoin('users', 'musyrif.id_user', '=', 'users.id')
            ->select('musyrif.*', 'users.email as email_akun')
            ->where('musyrif.id_musyrif', $id)
            ->first();

        abort_if(!$musyrif, 404);

        $daftarHalaqah = Schema::hasTable('halaqah')
            ? DB::table('halaqah')
                ->leftJoin('musyrif', 'halaqah.id_musyrif', '=', 'musyrif.id_musyrif')
                ->select('halaqah.*', 'musyrif.nama_musyrif as nama_pembimbing_saat_ini')
                ->orderBy('halaqah.nama_halaqah')
                ->get()
            : collect();

        $halaqahTerpilihIds = $daftarHalaqah
            ->where('id_musyrif', $id)
            ->pluck('id_halaqah')
            ->toArray();

        return view('musyrif.edit', compact('musyrif', 'daftarHalaqah', 'halaqahTerpilihIds'));
    }

    /**
     * Update Data Musyrif & Sinkronkan Halaqah Binaan
     */
    public function update(Request $request, int $id)
    {
        $this->authorizePengelola($request);

        $musyrif = DB::table('musyrif')->where('id_musyrif', $id)->first();
        abort_if(!$musyrif, 404);

        $validated = $request->validate([
            'nama_musyrif'        => 'required|string|max:150',
            'nip'                 => 'nullable|string|max:50',
            'spesialisasi_qiraah' => 'nullable|string|max:100',
            'jenis_kelamin'       => 'required|in:L,P',
            'no_hp'               => 'nullable|string|max:25',
            'alamat'              => 'nullable|string|max:500',
            'status_aktif'        => 'nullable|boolean',
            'halaqah_ids'         => 'nullable|array',
            'halaqah_ids.*'       => 'integer|exists:halaqah,id_halaqah',
            'email'               => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($musyrif->id_user ?? null),
            ],
            'password'            => 'nullable|string|min:6|confirmed',
        ]);

        DB::transaction(function () use ($musyrif, $validated, $id) {
            $updateMusyrif = [
                'nama_musyrif' => $validated['nama_musyrif'],
            ];

            if (Schema::hasColumn('musyrif', 'nama_lengkap')) {
                $updateMusyrif['nama_lengkap'] = $validated['nama_musyrif'];
            }
            if (Schema::hasColumn('musyrif', 'jenis_kelamin')) {
                $updateMusyrif['jenis_kelamin'] = $validated['jenis_kelamin'];
            }
            if (Schema::hasColumn('musyrif', 'spesialisasi_qiraah')) {
                $updateMusyrif['spesialisasi_qiraah'] = $validated['spesialisasi_qiraah'] ?? null;
            }
            if (Schema::hasColumn('musyrif', 'alamat')) {
                $updateMusyrif['alamat'] = $validated['alamat'] ?? null;
            }
            if (Schema::hasColumn('musyrif', 'status_aktif') && isset($validated['status_aktif'])) {
                $updateMusyrif['status_aktif'] = (bool) $validated['status_aktif'];
            }

            foreach (['nip', 'kode_musyrif', 'nik'] as $colNip) {
                if (Schema::hasColumn('musyrif', $colNip)) {
                    $updateMusyrif[$colNip] = $validated['nip'] ?? null;
                    break;
                }
            }

            foreach (['no_hp', 'no_whatsapp', 'telepon', 'no_telp'] as $colHp) {
                if (Schema::hasColumn('musyrif', $colHp)) {
                    $updateMusyrif[$colHp] = $validated['no_hp'] ?? null;
                    break;
                }
            }

            if (Schema::hasColumn('musyrif', 'updated_at')) {
                $updateMusyrif['updated_at'] = now();
            }

            DB::table('musyrif')->where('id_musyrif', $id)->update($updateMusyrif);

            if (!empty($musyrif->id_user)) {
                $updateUser = [
                    'name' => $validated['nama_musyrif'],
                ];
                if (!empty($validated['email'])) {
                    $updateUser['email'] = $validated['email'];
                }
                if (!empty($validated['password'])) {
                    $updateUser['password'] = Hash::make($validated['password']);
                }
                if (Schema::hasColumn('users', 'updated_at')) {
                    $updateUser['updated_at'] = now();
                }

                DB::table('users')->where('id', $musyrif->id_user)->update($updateUser);
            }

            // Perbarui penugasan Halaqah untuk Musyrif ini
            if (Schema::hasTable('halaqah') && Schema::hasColumn('halaqah', 'id_musyrif')) {
                $selectedIds = array_map('intval', $validated['halaqah_ids'] ?? []);

                // Lepaskan halaqah lama milik musyrif ini yang tidak lagi dicentang
                $removedIds = DB::table('halaqah')
                    ->where('id_musyrif', $id)
                    ->whereNotIn('id_halaqah', empty($selectedIds) ? [0] : $selectedIds)
                    ->pluck('id_halaqah')
                    ->toArray();

                if (!empty($removedIds)) {
                    DB::table('halaqah')
                        ->whereIn('id_halaqah', $removedIds)
                        ->update(['id_musyrif' => null]);

                    foreach ($removedIds as $remId) {
                        $this->syncMusyrifKeSantri((int) $remId, null);
                    }
                }

                // Tautkan halaqah yang dicentang
                if (!empty($selectedIds)) {
                    DB::table('halaqah')
                        ->whereIn('id_halaqah', $selectedIds)
                        ->update(['id_musyrif' => $id]);

                    foreach ($selectedIds as $selId) {
                        $this->syncMusyrifKeSantri((int) $selId, $id);
                    }
                }
            }
        });

        return redirect()
            ->route('musyrif.index')
            ->with('success', "Data musyrif {$validated['nama_musyrif']} dan penugasan halaqahnya berhasil diperbarui.");
    }

    /**
     * Buat Halaqah Baru & Langsung Hubungkan ke Musyrif
     */
    public function storeHalaqah(Request $request)
    {
        $this->authorizePengelola($request);

        $validated = $request->validate([
            'nama_halaqah'     => 'required|string|max:120',
            'id_musyrif'       => 'nullable|integer|exists:musyrif,id_musyrif',
            'kategori_tingkat' => 'nullable|string|max:80',
            'tahun_ajaran'     => 'nullable|string|max:30',
        ]);

        $halaqahData = [
            'nama_halaqah' => $validated['nama_halaqah'],
        ];

        if (Schema::hasColumn('halaqah', 'id_musyrif')) {
            $halaqahData['id_musyrif'] = $validated['id_musyrif'] ?? null;
        }
        if (Schema::hasColumn('halaqah', 'kategori_tingkat')) {
            $halaqahData['kategori_tingkat'] = $validated['kategori_tingkat'] ?? 'Tahfizh Reguler';
        }
        if (Schema::hasColumn('halaqah', 'tahun_ajaran')) {
            $halaqahData['tahun_ajaran'] = $validated['tahun_ajaran'] ?? (date('Y') . '/' . (date('Y') + 1));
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

        return back()->with('success', "Kelompok halaqah '{$validated['nama_halaqah']}' berhasil dibuat dan dihubungkan.");
    }

    /**
     * Ubah Musyrif Pembimbing untuk Halaqah Tertentu
     */
    public function assignHalaqah(Request $request, int $idHalaqah)
    {
        $this->authorizePengelola($request);

        $validated = $request->validate([
            'id_musyrif' => 'nullable|integer|exists:musyrif,id_musyrif',
        ]);

        $idMusyrif = !empty($validated['id_musyrif']) ? (int) $validated['id_musyrif'] : null;

        DB::table('halaqah')
            ->where('id_halaqah', $idHalaqah)
            ->update(['id_musyrif' => $idMusyrif]);

        $this->syncMusyrifKeSantri($idHalaqah, $idMusyrif);

        return back()->with('success', 'Pembimbing Musyrif untuk kelompok halaqah berhasil diperbarui.');
    }

    /**
     * Hapus Data Musyrif
     */
    public function destroy(Request $request, int $id)
    {
        $this->authorizePengelola($request);

        $musyrif = DB::table('musyrif')->where('id_musyrif', $id)->first();
        abort_if(!$musyrif, 404);

        DB::transaction(function () use ($musyrif, $id) {
            if (Schema::hasTable('halaqah') && Schema::hasColumn('halaqah', 'id_musyrif')) {
                DB::table('halaqah')->where('id_musyrif', $id)->update(['id_musyrif' => null]);
            }

            DB::table('musyrif')->where('id_musyrif', $id)->delete();

            if (!empty($musyrif->id_user)) {
                DB::table('users')->where('id', $musyrif->id_user)->delete();
            }
        });

        return redirect()
            ->route('musyrif.index')
            ->with('success', "Data musyrif {$musyrif->nama_musyrif} telah dihapus.");
    }
}