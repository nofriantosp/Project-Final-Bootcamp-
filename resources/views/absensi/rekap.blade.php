<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Absensi Bulanan - {{ config('app.name', 'MWH Tahfizh') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-emerald-900 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-wrap justify-between items-center gap-3">
            <div>
                <h1 class="font-bold text-lg">Rekapitulasi Absensi Bulanan Santri</h1>
                <p class="text-xs text-emerald-200">Laporan Persentase Kehadiran Halaqah Tahfizh</p>
            </div>
            <div class="flex items-center gap-2 text-xs">
                <a href="{{ route('absensi.index') }}"
                   class="bg-emerald-800 hover:bg-emerald-700 text-white font-semibold px-3.5 py-2 rounded-lg transition">
                    &larr; Input Absensi Harian
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-6 space-y-6">

        <!-- Filter Periode Rekap -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 flex flex-wrap items-end justify-between gap-4">
            <form method="GET" action="{{ route('absensi.rekap') }}" class="flex flex-wrap items-end gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Bulan</label>
                    <select name="bulan" class="border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $bulan === $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Tahun</label>
                    <select name="tahun" class="border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold">
                        @for($y = now()->year; $y >= now()->year - 3; $y--)
                            <option value="{{ $y }}" {{ $tahun === $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kelompok Halaqah</label>
                    <select name="id_halaqah" class="border border-slate-300 rounded-xl px-3 py-2 text-xs">
                        <option value="">Semua Halaqah</option>
                        @foreach($daftarHalaqah as $h)
                            <option value="{{ $h->id_halaqah }}" {{ $idHalaqah == $h->id_halaqah ? 'selected' : '' }}>
                                {{ $h->nama_halaqah }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit"
                        class="bg-slate-800 hover:bg-slate-900 text-white font-semibold px-4 py-2.5 rounded-xl text-xs">
                    Tampilkan Rekap
                </button>
            </form>

            <a href="{{ route('absensi.export', ['bulan' => $bulan, 'tahun' => $tahun, 'id_halaqah' => $idHalaqah]) }}"
               class="bg-emerald-700 hover:bg-emerald-800 text-white font-bold px-4 py-2.5 rounded-xl text-xs shadow transition">
                Unduh Excel (.CSV)
            </a>
        </div>

        <!-- Tabel Rekap -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-100 border-b border-slate-200 text-slate-600 uppercase text-[11px]">
                            <th class="py-3 px-4">No</th>
                            <th class="py-3 px-4">NIS</th>
                            <th class="py-3 px-4">Nama Santri</th>
                            <th class="py-3 px-4">Halaqah</th>
                            <th class="py-3 px-4 text-center text-emerald-700">Hadir</th>
                            <th class="py-3 px-4 text-center text-sky-700">Izin</th>
                            <th class="py-3 px-4 text-center text-amber-700">Sakit</th>
                            <th class="py-3 px-4 text-center text-red-700">Alpa</th>
                            <th class="py-3 px-4 text-center">Total Sesi</th>
                            <th class="py-3 px-4 text-right">Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($daftarSantri as $idx => $santri)
                            @php
                                $r = $rekapQuery->get($santri->id_santri);
                                $hadir = (int) ($r->total_hadir ?? 0);
                                $izin  = (int) ($r->total_izin ?? 0);
                                $sakit = (int) ($r->total_sakit ?? 0);
                                $alpa  = (int) ($r->total_alpa ?? 0);
                                $total = (int) ($r->total_pertemuan ?? 0);
                                $persen = $total > 0 ? round(($hadir / $total) * 100, 1) : 0;
                            @endphp
                            <tr class="hover:bg-slate-50/80">
                                <td class="py-3 px-4 text-slate-500">{{ $idx + 1 }}</td>
                                <td class="py-3 px-4 font-mono font-semibold text-emerald-800">{{ $santri->nis }}</td>
                                <td class="py-3 px-4 font-bold text-slate-900">{{ $santri->nama_santri }}</td>
                                <td class="py-3 px-4 text-slate-600">{{ $santri->halaqah->nama_halaqah ?? '-' }}</td>
                                <td class="py-3 px-4 text-center font-bold text-emerald-700">{{ $hadir }}</td>
                                <td class="py-3 px-4 text-center font-semibold text-sky-700">{{ $izin }}</td>
                                <td class="py-3 px-4 text-center font-semibold text-amber-700">{{ $sakit }}</td>
                                <td class="py-3 px-4 text-center font-bold text-red-600">{{ $alpa }}</td>
                                <td class="py-3 px-4 text-center font-semibold text-slate-700">{{ $total }}</td>
                                <td class="py-3 px-4 text-right">
                                    <span class="px-2.5 py-1 rounded-full font-bold {{ $persen >= 80 ? 'bg-emerald-100 text-emerald-800' : ($persen >= 60 ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                                        {{ $persen }}%
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-8 text-center text-slate-500">
                                    Tidak ada data santri untuk periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
