<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Musyrif & Halaqah - SIM Tahfizh</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
    <nav class="bg-emerald-900 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-wrap justify-between items-center gap-3">
            <div>
                <h1 class="font-bold text-lg">Manajemen Musyrif & Kelompok Halaqah</h1>
                <p class="text-xs text-emerald-200">Hubungkan pembimbing musyrif dengan kelompok halaqah binaan</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('musyrif.dashboard') }}" class="px-3.5 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-700 text-xs font-semibold transition">
                    Dashboard
                </a>
                <a href="{{ route('santri.index') }}" class="px-3.5 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-700 text-xs font-semibold transition">
                    Data Santri
                </a>
                <a href="{{ route('musyrif.create') }}" class="px-4 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-bold shadow transition">
                    + Tambah Musyrif
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-6 space-y-8">
        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- BAGIAN 1: DAFTAR MUSYRIF -->
        <section class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-base font-bold text-slate-900">1. Daftar Musyrif / Pembimbing</h2>
                <form method="GET" action="{{ route('musyrif.index') }}" class="flex flex-wrap gap-2">
                    <input type="text" name="q" value="{{ $keyword }}" placeholder="Cari nama atau email musyrif..."
                           class="border border-slate-300 rounded-xl px-3.5 py-1.5 text-sm bg-white">
                    <button type="submit" class="px-4 py-1.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold">
                        Cari
                    </button>
                    @if($keyword !== '')
                        <a href="{{ route('musyrif.index') }}" class="px-3 py-1.5 rounded-xl bg-slate-200 text-slate-700 text-sm">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-100 text-slate-600 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Nama Musyrif</th>
                            <th class="px-4 py-3">Email Login</th>
                            <th class="px-4 py-3">No. HP / WA</th>
                            <th class="px-4 py-3">Halaqah yang Diampu</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($daftarMusyrif as $idx => $m)
                            @php
                                $noHp = $m->no_hp ?? $m->no_whatsapp ?? $m->telepon ?? '-';
                                $listHalaqah = $halaqahPerMusyrif->get($m->id_musyrif, collect());
                            @endphp
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">{{ $daftarMusyrif->firstItem() + $idx }}</td>
                                <td class="px-4 py-3 font-semibold text-slate-900">
                                    {{ $m->nama_musyrif }}
                                    @if(!empty($m->nip ?? $m->kode_musyrif))
                                        <div class="text-xs font-normal text-slate-500">NIP: {{ $m->nip ?? $m->kode_musyrif }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $m->email_akun ?? '-' }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $noHp ?: '-' }}</td>
                                <td class="px-4 py-3">
                                    @if($listHalaqah->isNotEmpty())
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach($listHalaqah as $hlq)
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                                    {{ $hlq->nama_halaqah }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-xs italic text-slate-400">Belum ditugaskan ke halaqah</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('musyrif.edit', $m->id_musyrif) }}" class="text-amber-600 hover:underline font-semibold text-xs">
                                        Edit & Atur Halaqah
                                    </a>
                                    <form action="{{ route('musyrif.destroy', $m->id_musyrif) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus musyrif {{ $m->nama_musyrif }} beserta akun loginnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline font-semibold text-xs">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                                    Belum ada data musyrif terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div>{{ $daftarMusyrif->links() }}</div>
        </section>

        <!-- BAGIAN 2: PENGATURAN KELOMPOK HALAQAH & PEMBIMBING MUSYRIF -->
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form Buat Halaqah Baru + Pilih Musyrif -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm h-fit">
                <h2 class="text-base font-bold text-slate-900 mb-1">2. Tambah Halaqah Baru</h2>
                <p class="text-xs text-slate-500 mb-4">Buat kelompok halaqah dan langsung pilih Musyrif pembimbingnya.</p>

                <form method="POST" action="{{ route('musyrif.halaqah.store') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kelompok Halaqah <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_halaqah" required placeholder="Contoh: Halaqah Abu Bakar"
                               class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Musyrif Pembimbing</label>
                        <select name="id_musyrif" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm">
                            <option value="">-- Pilih Musyrif Pembimbing --</option>
                            @foreach($semuaMusyrif as $sm)
                                <option value="{{ $sm->id_musyrif }}">{{ $sm->nama_musyrif }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori / Tingkat</label>
                            <input type="text" name="kategori_tingkat" value="Tahfizh Reguler"
                                   class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" value="{{ date('Y') }}/{{ date('Y') + 1 }}"
                                   class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold shadow">
                        Simpan Kelompok Halaqah
                    </button>
                </form>
            </div>

            <!-- Tabel Penugasan Musyrif per Halaqah -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
                <div class="p-5 border-b border-slate-200">
                    <h2 class="text-base font-bold text-slate-900">3. Hubungkan Halaqah dengan Musyrif</h2>
                    <p class="text-xs text-slate-500">Pilih atau ganti Musyrif pembimbing pada masing-masing kelompok halaqah.</p>
                </div>
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-100 text-slate-600 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3">Nama Halaqah</th>
                            <th class="px-4 py-3 text-center">Santri</th>
                            <th class="px-4 py-3">Musyrif Pembimbing</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($daftarHalaqah as $h)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-900">{{ $h->nama_halaqah }}</div>
                                    <div class="text-xs text-slate-500">
                                        {{ $h->kategori_tingkat ?? 'Umum' }} &bull; TA {{ $h->tahun_ajaran ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                        {{ $jumlahSantriMap[$h->id_halaqah] ?? 0 }} Santri
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('musyrif.halaqah.assign', $h->id_halaqah) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <select name="id_musyrif" class="flex-1 min-w-[180px] border border-slate-300 rounded-xl px-3 py-1.5 text-xs">
                                            <option value="">-- Belum Ada Musyrif --</option>
                                            @foreach($semuaMusyrif as $sm)
                                                <option value="{{ $sm->id_musyrif }}" {{ $h->id_musyrif == $sm->id_musyrif ? 'selected' : '' }}>
                                                    {{ $sm->nama_musyrif }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold">
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-slate-500">
                                    Belum ada kelompok halaqah. Silakan buat melalui form di samping kiri.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>