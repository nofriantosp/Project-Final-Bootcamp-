<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QS. {{ $surah->nama_surah }} - Mushaf &amp; Audio MP3</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Amiri+Quran&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-arab {
            font-family: 'Amiri Quran', serif;
            line-height: 2.35;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 pb-28">

    <!-- Sticky Toolbar Atas -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-sm">
        <div class="max-w-5xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <a href="{{ route('quran.index') }}"
                   class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                    &larr; Daftar Surah
                </a>

                <select onchange="if(this.value) window.location.href=this.value"
                        class="px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-800 bg-white">
                    @foreach($semuaSurah as $item)
                        <option value="{{ route('quran.show', $item->id_surah) }}" {{ $item->id_surah === $surah->id_surah ? 'selected' : '' }}>
                            {{ $item->id_surah }}. {{ $item->nama_surah }} ({{ $item->jumlah_ayat }} ayat)
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Kontrol Ukuran Huruf & Mode Hafalan -->
            <div class="flex flex-wrap items-center gap-2 text-xs">
                @auth
                    @if(in_array(auth()->user()->role, ['admin', 'musyrif']))
                        <a href="{{ route('quran.audio.index', ['id_surah' => $surah->id_surah]) }}"
                           class="px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold transition">
                            + Upload MP3 Ustadz
                        </a>
                    @endif
                @endauth

                <button type="button" onclick="ubahUkuranArab(-3)"
                        class="px-2.5 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-100 font-bold">
                    A-
                </button>
                <button type="button" onclick="ubahUkuranArab(3)"
                        class="px-2.5 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-100 font-bold">
                    A+
                </button>

                <button type="button" onclick="toggleElemen('teks-latin', this)"
                        class="px-3 py-1.5 rounded-lg bg-emerald-100 text-emerald-800 font-semibold">
                    Latin: Aktif
                </button>
                <button type="button" onclick="toggleElemen('teks-terjemah', this)"
                        class="px-3 py-1.5 rounded-lg bg-emerald-100 text-emerald-800 font-semibold">
                    Terjemahan: Aktif
                </button>
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-6 space-y-6">

        @if(session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-900 px-4 py-3 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Header Informasi Surah -->
        <div class="bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-900 text-white rounded-2xl p-6 sm:p-8 text-center shadow">
            <span class="inline-block px-3 py-1 rounded-full bg-emerald-950/60 text-emerald-200 text-xs font-semibold mb-2">
                Surah ke-{{ $surah->id_surah }} &bull; {{ $surah->tempat_turun }} &bull; {{ $surah->jumlah_ayat }} Ayat &bull;
                Juz {{ $surah->juz_awal == $surah->juz_akhir ? $surah->juz_awal : $surah->juz_awal . '-' . $surah->juz_akhir }}
            </span>
            <h1 class="font-arab text-4xl sm:text-5xl text-amber-200 my-2">{{ $surah->nama_arab }}</h1>
            <h2 class="text-2xl font-bold">{{ $surah->nama_surah }}</h2>
            <p class="text-sm text-emerald-100/90 mt-1">Artinya: "{{ $surah->arti_surah }}"</p>

            @if(!in_array($surah->id_surah, [1, 9]))
                <div class="mt-6 pt-5 border-t border-emerald-700/70">
                    <p class="font-arab text-3xl sm:text-4xl text-white">
                        بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ
                    </p>
                </div>
            @endif
        </div>

        <!-- Panel Pemutar Audio MP3 Syekh & Ustadz -->
        <section class="bg-white p-5 rounded-2xl shadow-sm border border-emerald-200">
            <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Murottal Audio MP3</span>
                    <h3 class="text-base font-bold text-slate-900">Dengarkan Bacaan Syekh &amp; Ustadz</h3>
                </div>

                @if($daftarAudio->isNotEmpty())
                    <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                        <label for="pilih-qari" class="text-xs font-semibold text-slate-600">Pilih Qari:</label>
                        <select id="pilih-qari" onchange="gantiQari(this.value)"
                                class="w-full sm:w-80 px-3.5 py-2 rounded-xl border border-emerald-300 bg-emerald-50/50 text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-emerald-600">
                            @foreach($daftarAudio as $idx => $audio)
                                <option value="{{ $idx }}">
                                    [{{ $audio->qari->kategori }}] {{ $audio->qari->nama_qari }}
                                    {{ $audio->sumber_audio === 'lokal' ? '(Server Pesantren)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>

            @if($daftarAudio->isNotEmpty())
                <div class="mt-4 space-y-3">
                    <!-- Info Qari Aktif -->
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div class="flex items-center gap-2">
                            <span id="badge-kategori" class="px-2.5 py-0.5 rounded-full font-bold bg-emerald-100 text-emerald-800">
                                {{ $daftarAudio->first()->qari->kategori }}
                            </span>
                            <span id="info-qari" class="font-semibold text-slate-700">
                                {{ $daftarAudio->first()->qari->nama_qari }}
                            </span>
                            <span id="info-riwayat" class="text-slate-400 hidden sm:inline">
                                &bull; {{ $daftarAudio->first()->qari->asal_atau_riwayat }}
                            </span>
                        </div>
                        <a id="btn-download-mp3" href="{{ $daftarAudio->first()->stream_url }}" target="_blank" download
                           class="text-emerald-700 hover:text-emerald-900 font-semibold underline">
                            Unduh MP3
                        </a>
                    </div>

                    <!-- Kontrol Audio Kustom -->
                    <div class="bg-slate-900 text-white p-4 rounded-xl flex flex-col gap-3">
                        <audio id="quran-audio-player" preload="metadata" src="{{ $daftarAudio->first()->stream_url }}"></audio>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="geserDetik(-10)"
                                        class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold" title="Mundur 10 detik">
                                    -10d
                                </button>

                                <button type="button" id="btn-play-pause" onclick="togglePlayPause()"
                                        class="px-5 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs flex items-center gap-1.5 transition">
                                    <span id="ikon-play">&#9654;</span>
                                    <span id="teks-play">Putar Bacaan</span>
                                </button>

                                <button type="button" onclick="geserDetik(10)"
                                        class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold" title="Maju 10 detik">
                                    +10d
                                </button>
                            </div>

                            <!-- Pengatur Kecepatan & Ulangi Hafalan -->
                            <div class="flex items-center gap-2 text-xs">
                                <label class="text-slate-400">Kecepatan:</label>
                                <select id="kecepatan-audio" onchange="ubahKecepatan(this.value)"
                                        class="bg-slate-800 border border-slate-700 rounded-lg px-2 py-1 text-xs text-white">
                                    <option value="0.75">0.75x (Pelan)</option>
                                    <option value="1" selected>1.0x (Normal)</option>
                                    <option value="1.25">1.25x (Cepat)</option>
                                </select>

                                <button type="button" id="btn-loop" onclick="toggleLoop()"
                                        class="px-3 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold border border-slate-700">
                                    Ulangi: Mati
                                </button>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="flex items-center gap-3 text-xs text-slate-300">
                            <span id="waktu-sekarang" class="w-11 text-right font-mono">00:00</span>
                            <input type="range" id="seek-bar" value="0" min="0" max="100" step="0.1"
                                   oninput="geserProgress(this.value)"
                                   class="w-full accent-emerald-400 cursor-pointer h-1.5 bg-slate-700 rounded-lg">
                            <span id="waktu-total" class="w-11 font-mono">00:00</span>
                        </div>
                    </div>
                </div>
            @else
                <p class="text-xs text-slate-500 mt-3">
                    Audio MP3 untuk surah ini belum tersedia. Pastikan perangkat terhubung ke internet pada akses pertama atau unggah rekaman MP3 Ustadz melalui menu pengelola.
                </p>
            @endif
        </section>

        <!-- Daftar Ayat -->
        <div class="space-y-4">
            @forelse($daftarAyat as $ayat)
                @php
                    $isBookmarked = in_array($ayat->nomor_ayat, $bookmarkedAyat);
                @endphp
                <article id="ayat-{{ $ayat->nomor_ayat }}"
                         class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border {{ $isBookmarked ? 'border-emerald-500 ring-1 ring-emerald-500/30' : 'border-slate-200/80' }}">

                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 font-bold text-xs">
                                {{ $surah->id_surah }}:{{ $ayat->nomor_ayat }}
                            </span>
                            @if($isBookmarked)
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[11px] font-semibold">
                                    Ditandai Terakhir Baca
                                </span>
                            @endif
                        </div>

                        @auth
                            <form method="POST" action="{{ route('quran.bookmark') }}">
                                @csrf
                                <input type="hidden" name="id_surah" value="{{ $surah->id_surah }}">
                                <input type="hidden" name="nomor_ayat" value="{{ $ayat->nomor_ayat }}">
                                <button type="submit"
                                        class="text-xs font-medium px-3 py-1.5 rounded-lg border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50 text-slate-600 hover:text-emerald-800 transition">
                                    {{ $isBookmarked ? 'Perbarui Penanda' : 'Tandai Terakhir Baca' }}
                                </button>
                            </form>
                        @endauth
                    </div>

                    <p dir="rtl" class="font-arab teks-arab text-right text-slate-900 my-3" style="font-size: 30px;">
                        {{ $ayat->teks_arab }}
                        <span class="inline-block mx-1 text-emerald-700 text-2xl">﴿{{ $ayat->nomor_ayat }}﴾</span>
                    </p>

                    @if($ayat->teks_latin)
                        <p class="teks-latin text-sm italic text-emerald-800/90 mt-3">
                            {{ $ayat->teks_latin }}
                        </p>
                    @endif

                    <p class="teks-terjemah text-sm text-slate-600 leading-relaxed mt-2">
                        {{ $ayat->terjemahan_id }}
                    </p>
                </article>
            @empty
                <div class="bg-white p-8 rounded-2xl border text-center space-y-2">
                    <p class="font-semibold text-slate-800">Ayat untuk surah ini belum dimuat ke database lokal.</p>
                    <p class="text-xs text-slate-500">
                        Jalankan perintah: <code class="bg-slate-100 px-2 py-0.5 rounded text-emerald-800">php artisan quran:sync --surah={{ $surah->id_surah }}</code>
                    </p>
                </div>
            @endforelse
        </div>

        <!-- Navigasi Surah Sebelumnya & Berikutnya -->
        <div class="flex justify-between items-center pt-2 pb-4 gap-4">
            @if($surahSebelumnya)
                <a href="{{ route('quran.show', $surahSebelumnya->id_surah) }}"
                   class="px-4 py-3 rounded-xl bg-white border border-slate-300 hover:border-emerald-600 text-xs sm:text-sm font-semibold text-slate-700 transition">
                    &larr; {{ $surahSebelumnya->id_surah }}. {{ $surahSebelumnya->nama_surah }}
                </a>
            @else
                <div></div>
            @endif

            @if($surahBerikutnya)
                <a href="{{ route('quran.show', $surahBerikutnya->id_surah) }}"
                   class="px-4 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-xs sm:text-sm font-semibold text-white shadow transition">
                    {{ $surahBerikutnya->id_surah }}. {{ $surahBerikutnya->nama_surah }} &rarr;
                </a>
            @endif
        </div>
    </main>

    @php
        $audioQariList = $daftarAudio->map(function ($a) {
            return [
                'nama'     => $a->qari->nama_qari,
                'kategori' => $a->qari->kategori,
                'riwayat'  => $a->qari->asal_atau_riwayat ?? '',
                'url'      => $a->stream_url,
            ];
        })->values();
    @endphp

    <script>
        // Data daftar MP3 Qari (Syekh & Ustadz) untuk surah ini
        const daftarAudioQari = @json($audioQariList);

        const audioPlayer = document.getElementById('quran-audio-player');
        const seekBar = document.getElementById('seek-bar');
        const waktuSekarang = document.getElementById('waktu-sekarang');
        const waktuTotal = document.getElementById('waktu-total');
        const teksPlay = document.getElementById('teks-play');
        const ikonPlay = document.getElementById('ikon-play');

        function formatDetik(detik) {
            if (isNaN(detik) || !isFinite(detik)) return '00:00';
            const menit = Math.floor(detik / 60);
            const sisa = Math.floor(detik % 60);
            return String(menit).padStart(2, '0') + ':' + String(sisa).padStart(2, '0');
        }

        if (audioPlayer) {
            audioPlayer.addEventListener('loadedmetadata', () => {
                waktuTotal.textContent = formatDetik(audioPlayer.duration);
            });

            audioPlayer.addEventListener('timeupdate', () => {
                if (audioPlayer.duration) {
                    seekBar.value = (audioPlayer.currentTime / audioPlayer.duration) * 100;
                    waktuSekarang.textContent = formatDetik(audioPlayer.currentTime);
                }
            });

            audioPlayer.addEventListener('play', () => {
                ikonPlay.innerHTML = '&#10074;&#10074;';
                teksPlay.textContent = 'Jeda';
            });

            audioPlayer.addEventListener('pause', () => {
                ikonPlay.innerHTML = '&#9654;';
                teksPlay.textContent = 'Putar Bacaan';
            });

            audioPlayer.addEventListener('ended', () => {
                ikonPlay.innerHTML = '&#9654;';
                teksPlay.textContent = 'Putar Ulang';
            });
        }

        function togglePlayPause() {
            if (!audioPlayer) return;
            if (audioPlayer.paused) {
                audioPlayer.play();
            } else {
                audioPlayer.pause();
            }
        }

        function geserDetik(delta) {
            if (!audioPlayer) return;
            audioPlayer.currentTime = Math.max(0, Math.min(audioPlayer.duration || 0, audioPlayer.currentTime + delta));
        }

        function geserProgress(persen) {
            if (!audioPlayer || !audioPlayer.duration) return;
            audioPlayer.currentTime = (persen / 100) * audioPlayer.duration;
        }

        function ubahKecepatan(rate) {
            if (!audioPlayer) return;
            audioPlayer.playbackRate = parseFloat(rate);
        }

        function toggleLoop() {
            if (!audioPlayer) return;
            audioPlayer.loop = !audioPlayer.loop;
            const btn = document.getElementById('btn-loop');
            if (audioPlayer.loop) {
                btn.textContent = 'Ulangi: Aktif';
                btn.classList.add('bg-emerald-600', 'text-white', 'border-emerald-500');
                btn.classList.remove('bg-slate-800', 'text-slate-300');
            } else {
                btn.textContent = 'Ulangi: Mati';
                btn.classList.remove('bg-emerald-600', 'text-white', 'border-emerald-500');
                btn.classList.add('bg-slate-800', 'text-slate-300');
            }
        }

        function gantiQari(index) {
            const qari = daftarAudioQari[index];
            if (!qari || !audioPlayer) return;

            const sedangDiputar = !audioPlayer.paused;
            audioPlayer.src = qari.url;
            audioPlayer.playbackRate = parseFloat(document.getElementById('kecepatan-audio').value);

            document.getElementById('info-qari').textContent = qari.nama;
            document.getElementById('info-riwayat').textContent = qari.riwayat ? '• ' + qari.riwayat : '';
            document.getElementById('btn-download-mp3').href = qari.url;

            const badge = document.getElementById('badge-kategori');
            badge.textContent = qari.kategori;
            if (qari.kategori === 'Ustadz') {
                badge.className = 'px-2.5 py-0.5 rounded-full font-bold bg-amber-100 text-amber-800';
            } else {
                badge.className = 'px-2.5 py-0.5 rounded-full font-bold bg-emerald-100 text-emerald-800';
            }

            seekBar.value = 0;
            waktuSekarang.textContent = '00:00';
            if (sedangDiputar) {
                audioPlayer.play();
            }
        }

        let ukuranSaatIni = 30;
        function ubahUkuranArab(delta) {
            ukuranSaatIni = Math.min(48, Math.max(20, ukuranSaatIni + delta));
            document.querySelectorAll('.teks-arab').forEach(el => {
                el.style.fontSize = ukuranSaatIni + 'px';
            });
        }

        function toggleElemen(className, btn) {
            const elements = document.querySelectorAll('.' + className);
            let tersembunyi = false;

            elements.forEach(el => {
                el.classList.toggle('hidden');
                tersembunyi = el.classList.contains('hidden');
            });

            const label = className === 'teks-latin' ? 'Latin' : 'Terjemahan';
            if (tersembunyi) {
                btn.textContent = label + ': Sembunyi';
                btn.classList.remove('bg-emerald-100', 'text-emerald-800');
                btn.classList.add('bg-slate-200', 'text-slate-600');
            } else {
                btn.textContent = label + ': Aktif';
                btn.classList.remove('bg-slate-200', 'text-slate-600');
                btn.classList.add('bg-emerald-100', 'text-emerald-800');
            }
        }
    </script>
</body>
</html>
