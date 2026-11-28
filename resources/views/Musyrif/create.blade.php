<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Musyrif Baru - SIM Tahfizh</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
    <nav class="bg-emerald-900 text-white shadow">
        <div class="max-w-4xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="font-bold text-lg">Tambah Musyrif Baru</h1>
            <a href="{{ route('musyrif.index') }}" class="text-xs px-3.5 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-700">
                ← Kembali ke Daftar Musyrif
            </a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-6">
        @if($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('musyrif.store') }}" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
            @csrf

            <div>
                <h2 class="text-sm font-bold text-emerald-900 uppercase tracking-wide border-b pb-2 mb-4">
                    1. Profil Musyrif / Pembimbing
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap & Gelar <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_musyrif" value="{{ old('nama_musyrif') }}" required
                               placeholder="Contoh: Ustadz Asnul Umair, S.HI., ME.Sy"
                               class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NIP / Kode Musyrif</label>
                        <input type="text" name="nip" value="{{ old('nip') }}" placeholder="Opsional"
                               class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Spesialisasi Qira'ah</label>
                        <input type="text" name="spesialisasi_qiraah" value="{{ old('spesialisasi_qiraah', 'Hafs \'an \'Ashim') }}"
                               class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                        <select name="jenis_kelamin" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                            <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki (Ustadz)</option>
                            <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan (Ustadzah)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor HP / WhatsApp</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx"
                               class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-2">Hubungkan ke Kelompok Halaqah (Bisa pilih lebih dari satu)</label>
                        @if($daftarHalaqah->isNotEmpty())
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                                @foreach($daftarHalaqah as $h)
                                    <label class="flex items-start gap-2.5 p-2 rounded-lg bg-white border border-slate-200 cursor-pointer hover:border-emerald-500">
                                        <input type="checkbox" name="halaqah_ids[]" value="{{ $h->id_halaqah }}"
                                               {{ in_array($h->id_halaqah, old('halaqah_ids', [])) ? 'checked' : '' }}
                                               class="mt-1 rounded text-emerald-600">
                                        <div class="text-xs">
                                            <div class="font-bold text-slate-800">{{ $h->nama_halaqah }}</div>
                                            <div class="text-slate-500">
                                                Pembimbing saat ini: {{ $h->nama_pembimbing_saat_ini ?? 'Belum ada' }}
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <p class="text-xs text-slate-500 italic">Belum ada kelompok halaqah tersedia.</p>
                        @endif
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat</label>
                        <textarea name="alamat" rows="2" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">{{ old('alamat') }}</textarea>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-sm font-bold text-emerald-900 uppercase tracking-wide border-b pb-2 mb-4">
                    2. Akun Login Aplikasi
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Email Login <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               placeholder="musyrif@tahfizh.id"
                               class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                               class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password_confirmation" required minlength="6" placeholder="Ulangi password"
                               class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('musyrif.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold shadow">
                    Simpan Data Musyrif
                </button>
            </div>
        </form>
    </main>
</body>
</html>