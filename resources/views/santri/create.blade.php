<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Anggota Santri Baru - {{ config('app.name', 'MWH Tahfizh') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-emerald-900 text-white shadow">
        <div class="max-w-4xl mx-auto px-4 py-4 flex justify-between items-center">
            <div>
                <h1 class="font-bold text-lg">Tambah Anggota Santri Baru</h1>
                <p class="text-xs text-emerald-200">Registrasi Santri ke Program Tahfizh Pesantren</p>
            </div>
            <a href="{{ route('santri.index') }}"
               class="bg-emerald-800 hover:bg-emerald-700 text-white text-xs font-semibold px-3.5 py-2 rounded-lg transition">
                &larr; Daftar Santri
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

        <form method="POST" action="{{ route('santri.store') }}" class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-slate-200 space-y-5">
            @csrf

            <div class="border-b border-slate-100 pb-3">
                <h2 class="font-bold text-base text-slate-900">Identitas Pribadi Santri</h2>
                <p class="text-xs text-slate-500">Lengkapi biodata dasar santri untuk keperluan absensi dan pemantauan setoran hafalan.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Induk Santri (NIS) <span class="text-red-500">*</span></label>
                    <input type="text" name="nis" value="{{ old('nis', $saranNis) }}" required
                           class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap Santri <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_santri" value="{{ old('nama_santri') }}" required placeholder="Contoh: Muhammad Fatih Al-Ghifari"
                           class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                    <select name="jenis_kelamin" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                        <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki (Putra / Banin)</option>
                        <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan (Putri / Banat)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                           class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Asal Santri</label>
                <textarea name="alamat" rows="2" placeholder="Alamat lengkap domisili santri..."
                          class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm">{{ old('alamat') }}</textarea>
            </div>

            <div class="border-b border-slate-100 pb-3 pt-2">
                <h2 class="font-bold text-base text-slate-900">Penempatan Halaqah &amp; Target Hafalan</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kelompok Halaqah</label>
                    <select name="id_halaqah" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                        <option value="">-- Pilih Halaqah --</option>
                        @foreach($daftarHalaqah as $h)
                            <option value="{{ $h->id_halaqah }}" {{ old('id_halaqah') == $h->id_halaqah ? 'selected' : '' }}>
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
                            <option value="{{ $m->id_musyrif }}" {{ old('id_musyrif') == $m->id_musyrif ? 'selected' : '' }}>
                                {{ $m->nama_musyrif }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Target Hafalan (Juz) <span class="text-red-500">*</span></label>
                    <input type="number" name="target_juz" min="1" max="30" value="{{ old('target_juz', 30) }}" required
                           class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <!-- Penautan Wali Santri -->
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <label class="text-xs font-bold text-slate-800">Wali Santri / Orang Tua</label>
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-emerald-800 cursor-pointer">
                        <input type="checkbox" name="buat_wali_baru" value="1" id="toggle-wali-baru"
                               onchange="toggleFormWali(this.checked)" {{ old('buat_wali_baru') ? 'checked' : '' }}>
                        Daftarkan Data Wali Baru Sekaligus
                    </label>
                </div>

                <div id="pilih-wali-lama">
                    <select name="id_wali" class="w-full border border-slate-300 bg-white rounded-xl px-3.5 py-2.5 text-sm">
                        <option value="">-- Pilih dari Daftar Wali Terdaftar --</option>
                        @foreach($daftarWali as $w)
                            <option value="{{ $w->id_wali }}" {{ old('id_wali') == $w->id_wali ? 'selected' : '' }}>
                                {{ $w->nama_lengkap }} ({{ $w->no_whatsapp ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="form-wali-baru" class="hidden grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap Wali</label>
                        <input type="text" name="nama_wali_baru" value="{{ old('nama_wali_baru') }}" placeholder="Contoh: Bapak H. Ahmad Sulaiman"
                               class="w-full border border-slate-300 bg-white rounded-xl px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nomor WhatsApp Wali</label>
                        <input type="text" name="wa_wali_baru" value="{{ old('wa_wali_baru') }}" placeholder="Contoh: 081234567890"
                               class="w-full border border-slate-300 bg-white rounded-xl px-3 py-2 text-sm">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <a href="{{ route('santri.index') }}"
                   class="px-5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow transition">
                    Simpan Anggota Santri
                </button>
            </div>
        </form>
    </main>

    <script>
        function toggleFormWali(isBaru) {
            document.getElementById('pilih-wali-lama').classList.toggle('hidden', isBaru);
            const formBaru = document.getElementById('form-wali-baru');
            formBaru.classList.toggle('hidden', !isBaru);
            if (isBaru) {
                formBaru.classList.add('grid');
            } else {
                formBaru.classList.remove('grid');
            }
        }
        toggleFormWali(document.getElementById('toggle-wali-baru').checked);
    </script>
</body>
</html>
