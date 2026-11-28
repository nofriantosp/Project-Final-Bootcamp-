<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Halaqah Santri - {{ config('app.name', 'MWH Tahfizh') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 pb-20">

    <!-- Navbar -->
    <nav class="bg-emerald-900 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-wrap justify-between items-center gap-3">
            <div>
                <h1 class="font-bold text-lg">Absensi Kehadiran Halaqah Santri</h1>
                <p class="text-xs text-emerald-200">Pencatatan Kehadiran Setoran &amp; Muraja'ah Harian</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <a href="{{ route('absensi.rekap') }}"
                   class="bg-emerald-700 hover:bg-emerald-600 text-white font-semibold px-3.5 py-2 rounded-lg transition">
                    Rekap Bulanan
                </a>
                <a href="{{ route('santri.index') }}"
                   class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold px-3.5 py-2 rounded-lg transition">
                    Data Santri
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

        <!-- Panel Filter Tanggal & Sesi Halaqah -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <form method="GET" action="{{ route('absensi.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Absensi</label>
                    <input type="date" name="tanggal" value="{{ $tanggal }}"
                           class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Sesi Halaqah</label>
                    <select name="sesi" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold">
                        @foreach($daftarSesi as $itemSesi)
                            <option value="{{ $itemSesi }}" {{ $sesi === $itemSesi ? 'selected' : '' }}>
                                Ba'da {{ $itemSesi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kelompok Halaqah</label>
                    <select name="id_halaqah" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs">
                        <option value="">Semua Halaqah</option>
                        @foreach($daftarHalaqah as $h)
                            <option value="{{ $h->id_halaqah }}" {{ $idHalaqah == $h->id_halaqah ? 'selected' : '' }}>
                                {{ $h->nama_halaqah }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Santri</label>
                    <input type="text" name="q" value="{{ $keyword }}" placeholder="Nama atau NIS..."
                           class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs">
                </div>

                <button type="submit"
                        class="w-full bg-slate-800 hover:bg-slate-900 text-white font-semibold py-2.5 rounded-xl text-xs transition">
                    Tampilkan Daftar
                </button>
            </form>
        </div>

        <!-- Ringkasan Status Absensi Sesi Ini -->
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            <div class="bg-white p-4 rounded-xl border border-slate-200">
                <p class="text-[11px] font-semibold text-slate-500">Status Pencatatan</p>
                <p class="text-sm font-bold mt-1 {{ $ringkasan['sudah_dicatat'] ? 'text-emerald-700' : 'text-amber-600' }}">
                    {{ $ringkasan['sudah_dicatat'] ? 'Sudah Dicatat' : 'Belum Disimpan' }}
                </p>
            </div>
            <div class="bg-emerald-50 p-4 rounded-xl border border-emerald-200">
                <p class="text-[11px] font-semibold text-emerald-700">Hadir</p>
                <p class="text-xl font-bold text-emerald-900 mt-0.5">{{ $ringkasan['Hadir'] }}</p>
            </div>
            <div class="bg-sky-50 p-4 rounded-xl border border-sky-200">
                <p class="text-[11px] font-semibold text-sky-700">Izin</p>
                <p class="text-xl font-bold text-sky-900 mt-0.5">{{ $ringkasan['Izin'] }}</p>
            </div>
            <div class="bg-amber-50 p-4 rounded-xl border border-amber-200">
                <p class="text-[11px] font-semibold text-amber-700">Sakit</p>
                <p class="text-xl font-bold text-amber-900 mt-0.5">{{ $ringkasan['Sakit'] }}</p>
            </div>
            <div class="bg-red-50 p-4 rounded-xl border border-red-200">
                <p class="text-[11px] font-semibold text-red-700">Alpa</p>
                <p class="text-xl font-bold text-red-900 mt-0.5">{{ $ringkasan['Alpa'] }}</p>
            </div>
        </div>

        <!-- Form Lembar Absensi Massal -->
        @if($daftarSantri->isNotEmpty())
            <form method="POST" action="{{ route('absensi.store') }}" class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                @csrf
                <input type="hidden" name="tanggal_absensi" value="{{ $tanggal }}">
                <input type="hidden" name="sesi_halaqah" value="{{ $sesi }}">

                <div class="p-4 sm:p-5 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3 bg-slate-50/70">
                    <div>
                        <h2 class="font-bold text-sm sm:text-base text-slate-900">
                            Lembar Absensi: {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }} &bull; Sesi {{ $sesi }}
                        </h2>
                        <p class="text-xs text-slate-500">Total {{ $daftarSantri->count() }} santri aktif ditampilkan.</p>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" onclick="tandaiSemuaHadir()"
                                class="px-3.5 py-2 rounded-xl bg-emerald-100 hover:bg-emerald-200 text-emerald-900 text-xs font-bold transition">
                            &#10003; Tandai Semua Hadir
                        </button>
                        <button type="submit"
                                class="px-5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow transition">
                            Simpan Absensi
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-100 border-b border-slate-200 text-slate-600 uppercase text-[11px]">
                                <th class="py-3 px-4 w-10">No</th>
                                <th class="py-3 px-4">Santri</th>
                                <th class="py-3 px-4">Halaqah</th>
                                <th class="py-3 px-4 text-center">Status Kehadiran</th>
                                <th class="py-3 px-4">Keterangan (Opsional)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($daftarSantri as $index => $santri)
                                @php
                                    $rekaman = $absensiTersimpan->get($santri->id_santri);
                                    $statusSaatIni = $rekaman ? $rekaman->status_kehadiran : 'Hadir';
                                    $ketSaatIni = $rekaman ? $rekaman->keterangan : '';
                                @endphp
                                <tr class="hover:bg-slate-50/80">
                                    <td class="py-3 px-4 font-semibold text-slate-500">{{ $index + 1 }}</td>
                                    <td class="py-3 px-4">
                                        <p class="font-bold text-slate-900">{{ $santri->nama_santri }}</p>
                                        <p class="text-[11px] font-mono text-slate-500">NIS: {{ $santri->nis }}</p>
                                    </td>
                                    <td class="py-3 px-4 text-slate-600">
                                        {{ $santri->halaqah->nama_halaqah ?? '-' }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex flex-wrap justify-center gap-1.5">
                                            @foreach(['Hadir' => 'emerald', 'Izin' => 'sky', 'Sakit' => 'amber', 'Alpa' => 'red'] as $labelStatus => $warna)
                                                <label class="cursor-pointer">
                                                    <input type="radio"
                                                           name="absensi[{{ $santri->id_santri }}][status]"
                                                           value="{{ $labelStatus }}"
                                                           class="peer sr-only radio-status-{{ strtolower($labelStatus) }}"
                                                           {{ $statusSaatIni === $labelStatus ? 'checked' : '' }}>
                                                    <span class="inline-block px-3 py-1.5 rounded-lg border border-slate-200 font-semibold text-slate-600 transition
                                                                 peer-checked:bg-{{ $warna }}-600 peer-checked:text-white peer-checked:border-{{ $warna }}-600">
                                                        {{ $labelStatus }}
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <input type="text"
                                               name="absensi[{{ $santri->id_santri }}][keterangan]"
                                               value="{{ $ketSaatIni }}"
                                               placeholder="Catatan izin/sakit..."
                                               class="w-full min-w-[160px] border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs focus:border-emerald-500">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-4 bg-slate-50 border-t border-slate-200 flex justify-end">
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow transition">
                        Simpan Semua Data Absensi
                    </button>
                </div>
            </form>
        @else
            <div class="bg-white p-8 rounded-2xl border border-slate-200 text-center space-y-3">
                <p class="font-bold text-slate-800">Belum ada data santri aktif untuk diabsen.</p>
                <a href="{{ route('santri.create') }}"
                   class="inline-block bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold px-4 py-2.5 rounded-xl">
                    + Tambah Anggota Santri Sekarang
                </a>
            </div>
        @endif
    </main>

    <script>
        function tandaiSemuaHadir() {
            document.querySelectorAll('.radio-status-hadir').forEach(radio => {
                radio.checked = true;
            });
        }
    </script>
</body>
</html>
