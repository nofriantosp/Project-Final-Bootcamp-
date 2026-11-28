<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota Santri - {{ config('app.name', 'MWH Tahfizh') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800">

    <!-- Navbar -->
    <nav class="bg-emerald-900 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-wrap justify-between items-center gap-3">
            <div>
                <h1 class="font-bold text-lg">SIM-Tahfizh Pesantren</h1>
                <p class="text-xs text-emerald-200">Manajemen Data Anggota Santri &amp; Kelompok Halaqah</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <a href="{{ route('absensi.index') }}"
                   class="bg-emerald-700 hover:bg-emerald-600 text-white font-semibold px-3.5 py-2 rounded-lg transition">
                    Absensi Harian
                </a>
                <a href="{{ route('quran.index') }}"
                   class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold px-3.5 py-2 rounded-lg transition">
                    Baca Al-Qur'an
                </a>
                <a href="{{ url('/dashboard') }}"
                   class="bg-emerald-950 hover:bg-slate-900 text-white font-semibold px-3.5 py-2 rounded-lg transition">
                    Dashboard
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-6 space-y-6">

        @if(session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-900 px-4 py-3 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-900 px-4 py-3 rounded-xl text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Kartu Ringkasan Santri -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                <p class="text-xs font-semibold text-slate-500">Total Santri Aktif</p>
                <p class="text-2xl font-bold text-emerald-800 mt-1">{{ $statistik['total_aktif'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                <p class="text-xs font-semibold text-slate-500">Santri Putra (Banin)</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $statistik['putra'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                <p class="text-xs font-semibold text-slate-500">Santri Putri (Banat)</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $statistik['putri'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                <p class="text-xs font-semibold text-slate-500">Alumni / Nonaktif</p>
                <p class="text-2xl font-bold text-slate-500 mt-1">{{ $statistik['nonaktif'] }}</p>
            </div>
        </div>

        <!-- Bar Aksi & Tambah Halaqah Cepat -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
            <!-- Filter Pencarian Santri -->
            <div class="lg:col-span-8 bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <h2 class="font-bold text-base text-slate-900">Daftar Anggota Santri</h2>
                    <a href="{{ route('santri.create') }}"
                       class="bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-sm transition">
                        + Tambah Anggota Santri
                    </a>
                </div>

                <form method="GET" action="{{ route('santri.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2.5">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau NIS..."
                           class="border border-slate-300 rounded-xl px-3 py-2 text-xs">

                    <select name="id_halaqah" class="border border-slate-300 rounded-xl px-3 py-2 text-xs">
                        <option value="">Semua Halaqah</option>
                        @foreach($daftarHalaqah as $h)
                            <option value="{{ $h->id_halaqah }}" {{ request('id_halaqah') == $h->id_halaqah ? 'selected' : '' }}>
                                {{ $h->nama_halaqah }}
                            </option>
                        @endforeach
                    </select>

                    <select name="jk" class="border border-slate-300 rounded-xl px-3 py-2 text-xs">
                        <option value="">Putra &amp; Putri</option>
                        <option value="L" {{ request('jk') === 'L' ? 'selected' : '' }}>Putra (L)</option>
                        <option value="P" {{ request('jk') === 'P' ? 'selected' : '' }}>Putri (P)</option>
                    </select>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="flex-1 bg-slate-800 hover:bg-slate-900 text-white font-semibold py-2 rounded-xl text-xs">
                            Filter
                        </button>
                        <a href="{{ route('santri.index') }}"
                           class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Form Cepat Tambah Kelompok Halaqah -->
            <div class="lg:col-span-4 bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                <h3 class="font-bold text-sm text-slate-900 mb-1">Tambah Kelompok Halaqah</h3>
                <p class="text-[11px] text-slate-500 mb-3">Buat grup halaqah baru sebelum mengelompokkan santri.</p>
                <form method="POST" action="{{ route('halaqah.store') }}" class="space-y-2">
                    @csrf
                    <input type="text" name="nama_halaqah" required placeholder="Contoh: Halaqah Abu Bakar Ash-Shiddiq"
                           class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs">
                    <div class="flex gap-2">
                        <input type="text" name="jadwal_setoran" placeholder="Jadwal (mis. Ba'da Subuh)"
                               class="flex-1 border border-slate-300 rounded-xl px-3 py-2 text-xs">
                        <button type="submit"
                                class="bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-4 py-2 rounded-xl text-xs">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Data Anggota Santri -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-100 border-b border-slate-200 text-slate-600 uppercase text-[11px]">
                            <th class="py-3 px-4">NIS</th>
                            <th class="py-3 px-4">Nama Santri</th>
                            <th class="py-3 px-4">L/P</th>
                            <th class="py-3 px-4">Kelompok Halaqah</th>
                            <th class="py-3 px-4">Wali Santri</th>
                            <th class="py-3 px-4">Target</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($daftarSantri as $santri)
                            <tr class="hover:bg-slate-50/80">
                                <td class="py-3.5 px-4 font-mono font-semibold text-emerald-800">{{ $santri->nis }}</td>
                                <td class="py-3.5 px-4">
                                    <p class="font-bold text-slate-900">{{ $santri->nama_santri }}</p>
                                    @if($santri->alamat)
                                        <p class="text-[11px] text-slate-400 truncate max-w-xs">{{ $santri->alamat }}</p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2 py-0.5 rounded font-bold {{ $santri->jenis_kelamin === 'L' ? 'bg-sky-100 text-sky-800' : 'bg-pink-100 text-pink-800' }}">
                                        {{ $santri->jenis_kelamin === 'L' ? 'Putra' : 'Putri' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-medium text-slate-700">
                                    {{ $santri->halaqah->nama_halaqah ?? 'Belum ditentukan' }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">
                                    {{ $waliMap[$santri->id_wali] ?? '-' }}
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-slate-700">
                                    {{ $santri->target_juz }} Juz
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($santri->status_aktif)
                                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-semibold">Aktif</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full bg-slate-200 text-slate-600 font-semibold">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right space-x-2">
                                    <a href="{{ route('santri.edit', $santri->id_santri) }}"
                                       class="text-amber-700 hover:text-amber-900 font-semibold">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('santri.destroy', $santri->id_santri) }}"
                                          class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus anggota santri {{ $santri->nama_santri }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-slate-500">
                                    Belum ada data anggota santri. Klik tombol <strong>+ Tambah Anggota Santri</strong> di atas untuk mendaftarkan santri pertama.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $daftarSantri->links() }}
            </div>
        </div>
    </main>
</body>
</html>
