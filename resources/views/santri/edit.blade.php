<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Santri - {{ config('app.name', 'MWH Tahfizh') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-emerald-900 text-white shadow">
        <div class="max-w-4xl mx-auto px-4 py-4 flex justify-between items-center">
            <div>
                <h1 class="font-bold text-lg">Edit Data Anggota Santri</h1>
                <p class="text-xs text-emerald-200">{{ $santri->nama_santri }} (NIS: {{ $santri->nis }})</p>
            </div>
            <a href="{{ route('santri.index') }}"
               class="bg-emerald-800 hover:bg-emerald-700 text-white text-xs font-semibold px-3.5 py-2 rounded-lg transition">
                &larr; Kembali
            </a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-6">
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-900 px-4 py-3 rounded-xl text-sm mb-5">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('santri.update', $santri->id_santri) }}" class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-slate-200 space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Induk Santri (NIS) <span class="text-red-500">*</span></label>
                    <input type="text" name="nis" value="{{ old('nis', $santri->nis) }}" required
                           class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap Santri <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_santri" value="{{ old('nama_santri', $santri->nama_santri) }}" required
                           class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                    <select name="jenis_kelamin" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                        <option value="L" {{ old('jenis_kelamin', $santri->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki (Putra)</option>
                        <option value="P" {{ old('jenis_kelamin', $santri->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan (Putri)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($santri->tanggal_lahir)->format('Y-m-d')) }}"
                           class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat</label>
                <textarea name="alamat" rows="2" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm">{{ old('alamat', $santri->alamat) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kelompok Halaqah</label>
                    <select name="id_halaqah" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                        <option value="">-- Pilih Halaqah --</option>
                        @foreach($daftarHalaqah as $h)
                            <option value="{{ $h->id_halaqah }}" {{ old('id_halaqah', $santri->id_halaqah) == $h->id_halaqah ? 'selected' : '' }}>
                                {{ $h->nama_halaqah }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Musyrif Pembimbing</label>
                    <select name="id_musyrif" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                        <option value="">-- Pilih Musyrif --</option>
                        @foreach($daftarMusyrif as $m)
                            <option value="{{ $m->id_musyrif }}" {{ old('id_musyrif', $santri->id_musyrif) == $m->id_musyrif ? 'selected' : '' }}>
                                {{ $m->nama_musyrif }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Wali Santri</label>
                    <select name="id_wali" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                        <option value="">-- Pilih Wali --</option>
                        @foreach($daftarWali as $w)
                            <option value="{{ $w->id_wali }}" {{ old('id_wali', $santri->id_wali) == $w->id_wali ? 'selected' : '' }}>
                                {{ $w->nama_lengkap }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Target Hafalan (Juz)</label>
                    <input type="number" name="target_juz" min="1" max="30" value="{{ old('target_juz', $santri->target_juz) }}" required
                           class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status Keanggotaan</label>
                    <select name="status_aktif" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                        <option value="1" {{ old('status_aktif', $santri->status_aktif) ? 'selected' : '' }}>Aktif Mengikuti Halaqah</option>
                        <option value="0" {{ !old('status_aktif', $santri->status_aktif) ? 'selected' : '' }}>Nonaktif / Alumni</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <a href="{{ route('santri.index') }}"
                   class="px-5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </main>
</body>
</html>
