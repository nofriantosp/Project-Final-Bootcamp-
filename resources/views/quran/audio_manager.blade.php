<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Audio MP3 Syekh &amp; Ustadz - {{ config('app.name', 'MWH Tahfizh') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-emerald-900 text-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap justify-between items-center gap-3">
            <div>
                <h1 class="font-bold text-lg">Pengelola Audio MP3 Al-Qur'an</h1>
                <p class="text-xs text-emerald-200">Unggah Rekaman Murottal Ustadz Pesantren &amp; Kelola Daftar Syekh</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('quran.index') }}"
                   class="px-3.5 py-2 rounded-lg bg-emerald-800 hover:bg-emerald-700 text-xs font-semibold">
                    &larr; Kembali ke Mushaf
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-6 space-y-6">

        @if(session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-900 px-4 py-3 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-900 px-4 py-3 rounded-xl text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Form 1: Tambah Ustadz / Syekh Baru -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-sm border border-slate-200 h-fit">
                <h2 class="font-bold text-base text-slate-900 mb-1">1. Tambah Profil Ustadz / Syekh</h2>
                <p class="text-xs text-slate-500 mb-4">Daftarkan nama ustadz pesantren atau syekh sebelum mengunggah rekaman MP3-nya.</p>

                <form method="POST" action="{{ route('quran.qari.store') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori Qari</label>
                        <select name="kategori" required class="w-full border rounded-xl px-3 py-2 text-sm">
                            <option value="Ustadz">Ustadz Pesantren</option>
                            <option value="Syekh">Syekh Internasional</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap Qari</label>
                        <input type="text" name="nama_qari" required placeholder="Contoh: Ustadz Abdurrahman Al-Hafizh"
                               class="w-full border rounded-xl px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Keterangan / Riwayat Qira'ah</label>
                        <input type="text" name="asal_atau_riwayat" placeholder="Contoh: Pengampu Tahfizh Putra • Hafs an Ashim"
                               class="w-full border rounded-xl px-3 py-2 text-sm">
                    </div>
                    <button type="submit"
                            class="w-full bg-slate-800 hover:bg-slate-900 text-white font-semibold py-2.5 rounded-xl text-xs transition">
                        Simpan Profil Qari
                    </button>
                </form>
            </div>

            <!-- Form 2: Upload MP3 Bacaan Surah -->
            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                <h2 class="font-bold text-base text-slate-900 mb-1">2. Unggah / Tautkan MP3 Bacaan Surah</h2>
                <p class="text-xs text-slate-500 mb-4">Pilih surah dan nama Ustadz/Syekh, lalu unggah file MP3 lokal atau masukkan tautan URL.</p>

                <form method="POST" action="{{ route('quran.audio.store') }}" enctype="multipart/form-data" class="space-y-3.5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Pilih Surah (1 - 114)</label>
                            <select name="id_surah" required class="w-full border rounded-xl px-3 py-2 text-sm">
                                @foreach($daftarSurah as $surah)
                                    <option value="{{ $surah->id_surah }}" {{ request('id_surah') == $surah->id_surah ? 'selected' : '' }}>
                                        {{ $surah->id_surah }}. {{ $surah->nama_surah }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Pilih Qari (Ustadz / Syekh)</label>
                            <select name="id_qari" required class="w-full border rounded-xl px-3 py-2 text-sm">
                                @foreach($daftarQari as $qari)
                                    <option value="{{ $qari->id_qari }}">
                                        [{{ $qari->kategori }}] {{ $qari->nama_qari }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Sumber File Audio</label>
                        <select name="sumber_audio" id="sumber_audio" onchange="toggleSumberAudio(this.value)"
                                class="w-full border rounded-xl px-3 py-2 text-sm">
                            <option value="lokal">Upload File MP3 dari Komputer (Tersimpan Offline di Server)</option>
                            <option value="url">Gunakan Tautan URL MP3 Eksternal</option>
                        </select>
                    </div>

                    <div id="input-lokal">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">File Rekaman MP3 (Maks. 50 MB)</label>
                        <input type="file" name="file_mp3" accept=".mp3,.wav,.ogg,audio/*"
                               class="w-full border border-dashed border-emerald-400 bg-emerald-50/40 rounded-xl px-3 py-2.5 text-xs">
                    </div>

                    <div id="input-url" class="hidden">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">URL File MP3</label>
                        <input type="url" name="url_mp3" placeholder="https://contoh-server.com/audio/001.mp3"
                               class="w-full border rounded-xl px-3 py-2 text-sm">
                    </div>

                    <button type="submit"
                            class="bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-5 py-2.5 rounded-xl text-xs transition">
                        Simpan Audio MP3 Surah
                    </button>
                </form>
            </div>
        </div>

        <!-- Tabel Daftar Audio MP3 Tersimpan -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <h3 class="font-bold text-base text-slate-900">Daftar Rekaman MP3 Terpasang</h3>

                <form method="GET" action="{{ route('quran.audio.index') }}" class="flex flex-wrap gap-2">
                    <select name="id_qari" class="border rounded-lg px-2.5 py-1.5 text-xs">
                        <option value="">Semua Qari</option>
                        @foreach($daftarQari as $qari)
                            <option value="{{ $qari->id_qari }}" {{ request('id_qari') == $qari->id_qari ? 'selected' : '' }}>
                                {{ $qari->nama_qari }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white rounded-lg text-xs font-semibold">
                        Filter
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b bg-slate-50 text-slate-600">
                            <th class="py-2.5 px-3">Surah</th>
                            <th class="py-2.5 px-3">Qari (Syekh / Ustadz)</th>
                            <th class="py-2.5 px-3">Sumber</th>
                            <th class="py-2.5 px-3">Pratinjau</th>
                            <th class="py-2.5 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($daftarAudio as $audio)
                            <tr>
                                <td class="py-3 px-3 font-semibold">
                                    {{ $audio->id_surah }}. {{ $audio->surah->nama_surah ?? '-' }}
                                </td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-0.5 rounded font-bold {{ $audio->qari->kategori === 'Ustadz' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                        {{ $audio->qari->kategori }}
                                    </span>
                                    <span class="ml-1 font-medium">{{ $audio->qari->nama_qari }}</span>
                                </td>
                                <td class="py-3 px-3">
                                    {{ $audio->sumber_audio === 'lokal' ? 'File Lokal (' . ($audio->ukuran_file_kb ?? 0) . ' KB)' : 'URL Streaming' }}
                                </td>
                                <td class="py-3 px-3">
                                    <audio controls preload="none" class="h-8 w-52">
                                        <source src="{{ $audio->stream_url }}" type="audio/mpeg">
                                    </audio>
                                </td>
                                <td class="py-3 px-3 text-right">
                                    <form method="POST" action="{{ route('quran.audio.destroy', $audio->id_audio) }}"
                                          onsubmit="return confirm('Hapus rekaman MP3 ini?')">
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
                                <td colspan="5" class="py-6 text-center text-slate-500">
                                    Belum ada data audio MP3. Silakan unggah rekaman Ustadz atau buka surah pada Mushaf untuk menyinkronkan audio Syekh otomatis.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $daftarAudio->links() }}
            </div>
        </div>
    </main>

    <script>
        function toggleSumberAudio(val) {
            document.getElementById('input-lokal').classList.toggle('hidden', val !== 'lokal');
            document.getElementById('input-url').classList.toggle('hidden', val !== 'url');
        }
    </script>
</body>
</html>
