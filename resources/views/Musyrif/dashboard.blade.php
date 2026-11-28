<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Musyrif - SIM-Tahfizh Pesantren</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
    <nav class="bg-emerald-900 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-wrap justify-between items-center gap-3">
            <div>
                <h1 class="font-bold text-lg">SIM-Tahfizh Pesantren</h1>
                <p class="text-xs text-emerald-200">Panel Operasional Musyrif / Pembimbing Halaqah</p>
            </div>
            <div class="flex items-center gap-3 text-right text-sm">
                <!-- TAMBAHKAN TOMBOL BACA AL-QUR'AN DI SINI -->
                <a href="{{ route('quran.index') }}"
                   class="bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold px-3.5 py-2 rounded-lg transition">
                    Baca Al-Qur'an
                </a>

                <div>
                    <p class="font-medium">{{ $musyrif->nama_musyrif }}</p>
                    <p class="text-xs text-emerald-200">NIP: {{ $musyrif->nip ?? '-' }} &bull; {{ $musyrif->spesialisasi_qiraah }}</p>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="bg-emerald-950 hover:bg-red-600 text-white text-xs font-semibold px-3 py-2 rounded-lg transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-6 space-y-6">

    <!-- Header & Tombol Aksi Cepat Musyrif -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Dashboard Musyrif</h1>
            <p class="text-xs text-slate-500">Kelola halaqah, absensi harian, dan setoran hafalan santri.</p>
        </div>

        <!-- TEMPEL KODE TOMBOL DI SINI -->
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('absensi.index') }}"
            class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow transition">
                Input Absensi Harian
            </a>

            <a href="{{ route('absensi.rekap') }}"
            class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold transition">
                Rekap Absensi Bulanan
            </a>

            <a href="{{ route('santri.index') }}"
            class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold transition">
                Kelola Anggota Santri
            </a>
                <a href="{{ route('musyrif.index') }}"
                class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow transition">
                    Kelola Data Musyrif
                </a>
        </div>
    </div>

    <!-- Konten dashboard Anda berikutnya (kartu statistik, tabel setoran, dll.) -->

        
        @if(session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-900 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-900 px-4 py-3 rounded-lg">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Ringkasan Halaqah & Santri -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-xl shadow-sm border">
                <p class="text-sm text-slate-500">Halaqah Diampu</p>
                <p class="text-xl font-bold text-slate-900 mt-1">
                    {{ $daftarHalaqah->first()->nama_halaqah ?? 'Belum ada halaqah' }}
                </p>
                <p class="text-xs text-slate-400 mt-1">
                    Tingkat: {{ $daftarHalaqah->first()->kategori_tingkat ?? '-' }} &bull; TA {{ $daftarHalaqah->first()->tahun_ajaran ?? '-' }}
                </p>
            </div>
            <div class="bg-white p-5 rounded-xl shadow-sm border">
                <p class="text-sm text-slate-500">Total Santri Aktif</p>
                <p class="text-3xl font-bold text-emerald-700 mt-1">{{ $santriBimbingan->count() }} Santri</p>
            </div>
            <div class="bg-white p-5 rounded-xl shadow-sm border">
                <p class="text-sm text-slate-500">Peringatan Muraja'ah (&gt;14 Hari)</p>
                <p class="text-3xl font-bold text-amber-600 mt-1">{{ $peringatanMurajaah->count() }} Juz</p>
            </div>
        </div>

        <!-- Form Input Setoran Harian & Form Presensi -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form Input Setoran (Ziyadah / Muraja'ah) -->
            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border">
                <h2 class="font-bold text-lg text-slate-900 mb-1">Input Setoran Hafalan Harian</h2>
                <p class="text-xs text-slate-500 mb-4">Data yang disimpan akan langsung memperbarui progres pada Portal Monitoring Wali Santri.</p>

                <form action="{{ route('musyrif.setoran.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="id_musyrif" value="{{ $musyrif->id_musyrif }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Pilih Santri</label>
                            <select name="id_santri" required class="w-full border rounded-lg px-3 py-2 text-sm">
                                @foreach($santriBimbingan as $santri)
                                    <option value="{{ $santri->id_santri }}">
                                        {{ $santri->nama_lengkap }} (NIS: {{ $santri->nis }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Jenis Setoran</label>
                            <select name="jenis_setoran" required class="w-full border rounded-lg px-3 py-2 text-sm">
                                <option value="Ziyadah">Ziyadah (Hafalan Baru)</option>
                                <option value="Murajaah">Muraja'ah (Pengulangan)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Surah Mulai</label>
                            <select name="id_surah_mulai" required class="w-full border rounded-lg px-3 py-2 text-sm">
                                @foreach($daftarSurah as $surah)
                                    <option value="{{ $surah->id_surah }}">
                                        {{ $surah->id_surah }}. {{ $surah->nama_surah }} (Maks: {{ $surah->jumlah_ayat }} ayat)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Surah Selesai</label>
                            <select name="id_surah_selesai" required class="w-full border rounded-lg px-3 py-2 text-sm">
                                @foreach($daftarSurah as $surah)
                                    <option value="{{ $surah->id_surah }}">
                                        {{ $surah->id_surah }}. {{ $surah->nama_surah }} (Maks: {{ $surah->jumlah_ayat }} ayat)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Ayat Mulai</label>
                            <input type="number" name="ayat_mulai" min="1" value="1" required class="w-full border rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Ayat Selesai</label>
                            <input type="number" name="ayat_selesai" min="1" value="5" required class="w-full border rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Juz (1-30)</label>
                            <input type="number" name="juz" min="1" max="30" value="1" required class="w-full border rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Halaman Mushaf</label>
                            <input type="number" name="halaman_mushaf" min="1" max="604" placeholder="Opsional" class="w-full border rounded-lg px-3 py-2 text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Predikat Kelancaran</label>
                            <select name="predikat" required class="w-full border rounded-lg px-3 py-2 text-sm">
                                <option value="Mumtaz">Mumtaz (Sangat Lancar)</option>
                                <option value="Jayyid Jiddan">Jayyid Jiddan (Lancar)</option>
                                <option value="Jayyid">Jayyid (Cukup Lancar)</option>
                                <option value="Maqbul">Maqbul (Lulus Bersyarat)</option>
                                <option value="Mengulang">Mengulang</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Evaluasi Tajwid / Makhraj</label>
                            <input type="text" name="catatan_evaluasi" placeholder="Contoh: Perhatikan panjang mad wajib di ayat 4"
                                   class="w-full border rounded-lg px-3 py-2 text-sm">
                        </div>
                    </div>

                    <button type="submit" class="bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-5 py-2.5 rounded-lg text-sm">
                        Simpan Setoran Hafalan
                    </button>
                </form>
            </div>

            <!-- Form Presensi Halaqah -->
            <div class="bg-white p-6 rounded-xl shadow-sm border h-fit">
                <h2 class="font-bold text-lg text-slate-900 mb-1">Presensi Halaqah</h2>
                <p class="text-xs text-slate-500 mb-4">Catat kehadiran santri per sesi pertemuan.</p>

                <form action="{{ route('musyrif.absensi.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="hidden" name="id_musyrif" value="{{ $musyrif->id_musyrif }}">
                    <input type="hidden" name="id_halaqah" value="{{ $daftarHalaqah->first()->id_halaqah ?? '' }}">

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Santri</label>
                        <select name="id_santri" required class="w-full border rounded-lg px-3 py-2 text-sm">
                            @foreach($santriBimbingan as $santri)
                                <option value="{{ $santri->id_santri }}">{{ $santri->nama_lengkap }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal</label>
                            <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Sesi</label>
                            <select name="sesi_waktu" required class="w-full border rounded-lg px-3 py-2 text-sm">
                                <option value="Subuh">Ba'da Subuh</option>
                                <option value="Ashar">Ba'da Ashar</option>
                                <option value="Maghrib">Ba'da Maghrib</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Status Kehadiran</label>
                        <select name="status_kehadiran" required class="w-full border rounded-lg px-3 py-2 text-sm">
                            <option value="Hadir">Hadir</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Izin">Izin</option>
                            <option value="Alfa">Alfa (Tanpa Keterangan)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Keterangan (Opsional)</label>
                        <input type="text" name="keterangan" placeholder="Contoh: Izin pulang" class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                    <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-semibold py-2 rounded-lg text-sm">
                        Simpan Presensi
                    </button>
                </form>
            </div>
        </div>

        <!-- Riwayat Setoran Terakhir & Pesan dari Wali Santri -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border">
                <h3 class="font-bold text-lg text-slate-900 mb-4">Riwayat Setoran Santri Terbaru</h3>
                <div class="divide-y">
                    @forelse($riwayatSetoran as $setoran)
                        <div class="py-3 flex justify-between items-start gap-4">
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-bold text-slate-900">{{ $setoran->santri->nama_lengkap }}</span>
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded {{ $setoran->jenis_setoran === 'Ziyadah' ? 'bg-emerald-100 text-emerald-800' : 'bg-indigo-100 text-indigo-800' }}">
                                        {{ $setoran->jenis_setoran }}
                                    </span>
                                    <span class="text-sm text-slate-700">
                                        QS. {{ $setoran->surahMulai->nama_surah }} ({{ $setoran->ayat_mulai }}-{{ $setoran->ayat_selesai }}) &bull; Juz {{ $setoran->juz }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500 mt-1">
                                    {{ $setoran->waktu_setoran->format('d M Y, H:i') }} &bull; Catatan: {{ $setoran->catatan_evaluasi ?? '-' }}
                                </p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                                {{ $setoran->predikat }}
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada setoran yang tercatat.</p>
                    @endforelse
                </div>
            </div>

            <!-- Kotak Pesan Masuk dari Wali Santri -->
            <div class="bg-white p-6 rounded-xl shadow-sm border">
                <h3 class="font-bold text-lg text-slate-900 mb-4">Pesan dari Wali Santri</h3>
                <div class="space-y-3">
                    @forelse($pesanWali as $pesan)
                        <div class="p-3 rounded-lg bg-slate-50 border">
                            <p class="text-xs font-bold text-emerald-800">{{ $pesan->wali->nama_lengkap ?? 'Wali Santri' }}</p>
                            <p class="text-sm font-semibold text-slate-800 mt-0.5">{{ $pesan->subjek }}</p>
                            <p class="text-xs text-slate-600 mt-1">{{ $pesan->isi_pesan }}</p>
                            <p class="text-[11px] text-slate-400 mt-1">{{ $pesan->waktu_kirim->format('d M Y, H:i') }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada pesan masuk dari wali santri.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </main>
</body>
</html>