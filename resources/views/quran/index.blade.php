<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mushaf Al-Qur'an 30 Juz - {{ config('app.name', 'MWH Tahfizh') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Amiri+Quran&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-arab { font-family: 'Amiri Quran', serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <!-- Navbar -->
    <nav class="bg-emerald-900 text-white shadow sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 py-3.5 flex flex-wrap justify-between items-center gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('quran.index') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-lg bg-emerald-700 flex items-center justify-center font-bold text-emerald-100">
                        ق
                    </div>
                    <div>
                        <h1 class="font-bold text-base leading-tight">Mushaf Al-Qur'an Digital</h1>
                        <p class="text-[11px] text-emerald-200">{{ config('app.name', 'MWH Tahfizh') }} &bull; 114 Surah &bull; 30 Juz</p>
                    </div>
                </a>
            </div>

            <div class="flex items-center gap-2">
                @auth
                    @php
                        $dashboardUrl = match(auth()->user()->role) {
                            'wali'    => route('wali.dashboard'),
                            'musyrif' => route('musyrif.dashboard'),
                            default   => route('dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashboardUrl }}"
                       class="px-3.5 py-2 rounded-lg bg-emerald-800 hover:bg-emerald-700 text-xs font-semibold text-white transition">
                        &larr; Kembali ke Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-3.5 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-600 text-xs font-semibold text-white transition">
                        Masuk Akun
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-6 space-y-6">

        <!-- Banner Terakhir Dibaca (Untuk Pengguna Login) -->
        @if($terakhirBaca)
            <div class="bg-gradient-to-r from-emerald-800 to-teal-800 text-white p-5 rounded-2xl shadow-sm flex flex-wrap items-center justify-between gap-4">
                <div>
                    <span class="text-[11px] uppercase tracking-wider font-semibold text-emerald-200">Terakhir Dibaca</span>
                    <h2 class="text-lg font-bold mt-0.5">
                        QS. {{ $terakhirBaca->surah->nama_surah }} &bull; Ayat {{ $terakhirBaca->nomor_ayat }}
                    </h2>
                    <p class="text-xs text-emerald-100/80 mt-0.5">
                        Disimpan {{ $terakhirBaca->updated_at->diffForHumans() }}
                    </p>
                </div>
                <a href="{{ route('quran.show', $terakhirBaca->id_surah) }}#ayat-{{ $terakhirBaca->nomor_ayat }}"
                   class="px-4 py-2.5 bg-white text-emerald-900 hover:bg-emerald-50 font-bold text-xs rounded-xl shadow transition">
                    Lanjutkan Membaca &rarr;
                </a>
            </div>
        @endif

        <!-- Filter & Pencarian Surah -->
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200/80">
            <form method="GET" action="{{ route('quran.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-5">
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="Cari nama surah, nomor (1-114), atau arti..."
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                </div>
                <div class="md:col-span-3">
                    <select name="juz" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                        <option value="">Semua Juz (Juz 1 - 30)</option>
                        @for($j = 1; $j <= 30; $j++)
                            <option value="{{ $j }}" {{ request('juz') == $j ? 'selected' : '' }}>
                                Juz {{ $j }} {{ $j == 30 ? '(Juz Amma)' : '' }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="md:col-span-2">
                    <select name="tempat" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                        <option value="">Semua Golongan</option>
                        <option value="Makkiyah" {{ request('tempat') === 'Makkiyah' ? 'selected' : '' }}>Makkiyah</option>
                        <option value="Madaniyah" {{ request('tempat') === 'Madaniyah' ? 'selected' : '' }}>Madaniyah</option>
                    </select>
                </div>
                <div class="md:col-span-2 flex gap-2">
                    <button type="submit"
                            class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm py-2.5 rounded-xl transition">
                        Cari
                    </button>
                    @if(request()->hasAny(['q', 'juz', 'tempat']))
                        <a href="{{ route('quran.index') }}"
                           class="px-3 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-100 text-sm flex items-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Grid Daftar 114 Surah -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($daftarSurah as $surah)
                <a href="{{ route('quran.show', $surah->id_surah) }}"
                   class="group bg-white p-4 rounded-2xl border border-slate-200/90 hover:border-emerald-500 hover:shadow-md transition flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3.5">
                        <!-- Nomor Surah -->
                        <div class="w-11 h-11 rounded-xl bg-emerald-50 group-hover:bg-emerald-700 text-emerald-800 group-hover:text-white font-bold text-sm flex items-center justify-center shrink-0 transition">
                            {{ $surah->id_surah }}
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900 group-hover:text-emerald-800 transition">
                                {{ $surah->nama_surah }}
                            </h3>
                            <p class="text-xs text-slate-500">
                                {{ $surah->arti_surah }} &bull; {{ $surah->jumlah_ayat }} Ayat
                            </p>
                            <div class="flex items-center gap-1.5 mt-1">
                                <span class="px-2 py-0.5 text-[10px] font-semibold rounded {{ $surah->tempat_turun === 'Makkiyah' ? 'bg-amber-50 text-amber-700' : 'bg-sky-50 text-sky-700' }}">
                                    {{ $surah->tempat_turun }}
                                </span>
                                <span class="text-[10px] text-slate-400 font-medium">
                                    Juz {{ $surah->juz_awal == $surah->juz_akhir ? $surah->juz_awal : $surah->juz_awal . '-' . $surah->juz_akhir }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Nama Arab -->
                    <div class="text-right shrink-0">
                        <span class="font-arab text-2xl text-emerald-900 group-hover:text-emerald-700 leading-relaxed">
                            {{ $surah->nama_arab }}
                        </span>
                    </div>
                </a>
            @empty
                <div class="col-span-full bg-white p-10 rounded-2xl border text-center">
                    <p class="text-slate-500 text-sm">Surah tidak ditemukan. Pastikan seeder 114 surah sudah dijalankan.</p>
                </div>
            @endforelse
        </div>
    </main>
</body>
</html>
