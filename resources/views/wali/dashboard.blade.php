<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Monitoring Tahfizh - Wali Santri</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
  <nav class="bg-emerald-800 text-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap justify-between items-center gap-3">
            <div>
                <h1 class="font-bold text-lg">SIM-Tahfizh Pesantren</h1>
                <p class="text-xs text-emerald-200">Portal Monitoring Hafalan Wali Santri</p>
            </div>
            <div class="flex items-center gap-3 text-right text-sm">
                <!-- TAMBAHKAN TOMBOL BACA AL-QUR'AN DI SINI -->
                <a href="{{ route('quran.index') }}"
                   class="bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold px-3.5 py-2 rounded-lg transition">
                    Baca Al-Qur'an
                </a>

                <div>
                    <p class="font-medium">{{ $wali->nama_lengkap }}</p>
                    <p class="text-xs text-emerald-200">WA: {{ $wali->no_whatsapp }}</p>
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

    <main class="max-w-6xl mx-auto px-4 py-6 space-y-6">
        @if(session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <!-- Pemilih Anak (Jika memiliki lebih dari 1 anak di pesantren) -->
        <div class="bg-white p-4 rounded-xl shadow-sm border flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Profil Santri</span>
                <h2 class="text-xl font-bold text-slate-900">{{ $santriAktif->nama_lengkap }}</h2>
                <p class="text-sm text-slate-500">
                    NIS: {{ $santriAktif->nis }} &bull; Jenjang: {{ $santriAktif->jenjang }} &bull;
                    Halaqah: {{ $santriAktif->halaqahAktif->first()->nama_halaqah ?? '-' }}
                </p>
            </div>
            <div class="flex gap-2">
                @foreach($daftarAnak as $anak)
                    <a href="{{ route('wali.dashboard', $anak->id_santri) }}"
                       class="px-3 py-1.5 rounded-lg text-sm font-medium {{ $anak->id_santri === $santriAktif->id_santri ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        {{ $anak->nama_lengkap }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Ringkasan Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-xl shadow-sm border">
                <p class="text-sm text-slate-500">Total Hafalan Lulus Tasmi'</p>
                <p class="text-3xl font-bold text-emerald-700 mt-1">{{ $santriAktif->total_juz_tercapai }} Juz</p>
            </div>
            <div class="bg-white p-5 rounded-xl shadow-sm border">
                <p class="text-sm text-slate-500">Kehadiran Halaqah (Bulan Ini)</p>
                <p class="text-3xl font-bold text-slate-800 mt-1">{{ $absensiBulanIni['Hadir'] ?? 0 }} Sesi</p>
                <p class="text-xs text-slate-400 mt-1">
                    Sakit: {{ $absensiBulanIni['Sakit'] ?? 0 }} | Izin: {{ $absensiBulanIni['Izin'] ?? 0 }} | Alfa: {{ $absensiBulanIni['Alfa'] ?? 0 }}
                </p>
            </div>
            <div class="bg-white p-5 rounded-xl shadow-sm border">
                <p class="text-sm text-slate-500">Musyrif Pembimbing</p>
                <p class="text-lg font-bold text-slate-800 mt-1">
                    {{ $santriAktif->halaqahAktif->first()->musyrif->nama_musyrif ?? 'Belum ditentukan' }}
                </p>
            </div>
        </div>

        <!-- Peta Capaian 30 Juz -->
        <div class="bg-white p-6 rounded-xl shadow-sm border">
            <div class="flex flex-wrap justify-between items-center mb-4 gap-2">
                <h3 class="font-bold text-lg text-slate-900">Peta Capaian 30 Juz Al-Qur'an</h3>
                <div class="flex gap-3 text-xs">
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-emerald-600 inline-block"></span> Lulus Tasmi'</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-blue-500 inline-block"></span> Siap Ujian</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-amber-400 inline-block"></span> Proses Ziyadah</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-slate-200 inline-block"></span> Belum</span>
                </div>
            </div>
            <div class="grid grid-cols-5 sm:grid-cols-10 gap-2">
                @foreach($peta30Juz as $juz)
                    @php
                        $bg = match($juz->status_juz) {
                            'Lulus_Tasmi'    => 'bg-emerald-600 text-white',
                            'Siap_Ujian'     => 'bg-blue-500 text-white',
                            'Proses_Ziyadah' => 'bg-amber-400 text-slate-900',
                            default          => 'bg-slate-100 text-slate-500 border',
                        };
                    @endphp
                    <div class="p-2.5 rounded-lg text-center {{ $bg }}">
                        <div class="text-xs font-bold">Juz {{ $juz->nomor_juz }}</div>
                        <div class="text-[11px] mt-0.5">{{ number_format($juz->persentase_selesai, 0) }}%</div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Linimasa Setoran Harian & Kirim Pesan ke Musyrif -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border">
                <h3 class="font-bold text-lg text-slate-900 mb-4">Riwayat Setoran Harian Terbaru</h3>
                <div class="divide-y">
                    @forelse($riwayatSetoran as $setoran)
                        <div class="py-3 flex justify-between items-start gap-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded {{ $setoran->jenis_setoran === 'Ziyadah' ? 'bg-emerald-100 text-emerald-800' : 'bg-indigo-100 text-indigo-800' }}">
                                        {{ $setoran->jenis_setoran }}
                                    </span>
                                    <span class="font-bold text-slate-800">
                                        QS. {{ $setoran->surahMulai->nama_surah }} ({{ $setoran->ayat_mulai }} - {{ $setoran->ayat_selesai }})
                                    </span>
                                    <span class="text-xs text-slate-400">Juz {{ $setoran->juz }}</span>
                                </div>
                                <p class="text-sm text-slate-600 mt-1">
                                    Catatan Musyrif: {{ $setoran->catatan_evaluasi ?? 'Tidak ada catatan khusus.' }}
                                </p>
                                <p class="text-xs text-slate-400 mt-1">
                                    {{ $setoran->waktu_setoran->format('d M Y, H:i') }} &bull; Pembimbing: {{ $setoran->musyrif->nama_musyrif }}
                                </p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                                {{ $setoran->predikat }}
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada catatan setoran hafalan.</p>
                    @endforelse
                </div>
            </div>

            <!-- Form Pesan Satu Pintu -->
            <div class="bg-white p-6 rounded-xl shadow-sm border h-fit">
                <h3 class="font-bold text-lg text-slate-900 mb-2">Kirim Pesan ke Musyrif</h3>
                <p class="text-xs text-slate-500 mb-4">Sampaikan perkembangan kesehatan atau titip pesan motivasi untuk ananda.</p>
                <form action="{{ route('wali.kirim-pesan', $santriAktif->id_santri) }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Subjek</label>
                        <input type="text" name="subjek" required placeholder="Contoh: Kondisi kesehatan ananda"
                               class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Isi Pesan</label>
                        <textarea name="isi_pesan" rows="4" required placeholder="Tulis pesan untuk musyrif..."
                                  class="w-full border rounded-lg px-3 py-2 text-sm"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-semibold py-2 rounded-lg text-sm">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
