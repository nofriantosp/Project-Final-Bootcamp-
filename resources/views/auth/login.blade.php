<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - {{ config('app.name', 'MWH Tahfizh') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-900 flex items-center justify-center p-4">

    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-12">

        <!-- Panel Kiri: Identitas Pesantren & Informasi Sistem -->
        <div class="md:col-span-5 bg-emerald-800 text-white p-8 flex flex-col justify-between relative overflow-hidden">
            <div class="relative z-10">
                <div class="w-12 h-12 rounded-xl bg-emerald-700/80 border border-emerald-500/40 flex items-center justify-center mb-6">
                    <!-- Ikon Mushaf / Buku -->
                    <svg class="w-7 h-7 text-emerald-200" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                </div>

                <span class="inline-block px-3 py-1 text-[11px] font-semibold tracking-wider uppercase bg-emerald-900/60 text-emerald-200 rounded-full mb-3">
                    Sistem Informasi Tahfizh
                </span>
                <h1 class="text-2xl font-bold leading-snug">
                    {{ config('app.name', 'MWH Tahfizh') }}
                </h1>
                <p class="text-sm text-emerald-100/90 mt-3 leading-relaxed">
                    Platform pencatatan setoran hafalan <em>ziyadah</em> &amp; <em>muraja'ah</em> santri yang terintegrasi dengan pemantauan wali santri secara jarak jauh.
                </p>
            </div>

            <div class="relative z-10 mt-8 pt-6 border-t border-emerald-700/80 space-y-2.5 text-xs text-emerald-100">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span><strong>Wali Santri:</strong> Pantau capaian 30 Juz &amp; riwayat setoran anak</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                    <span><strong>Musyrif Halaqah:</strong> Input mutaba'ah harian &amp; presensi</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                    <span><strong>Tim Penguji:</strong> Penilaian ujian tasmi' &amp; e-syahadah</span>
                </div>
            </div>
        </div>

        <!-- Panel Kanan: Formulir Login -->
        <div class="md:col-span-7 p-8 sm:p-10 flex flex-col justify-center">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-slate-900">Assalamu'alaikum</h2>
                <p class="text-sm text-slate-500 mt-1">Silakan masuk menggunakan akun yang telah terdaftar di pesantren.</p>
            </div>

            <!-- Status Sesi (Misal setelah reset password) -->
            @if (session('status'))
                <div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-300 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Pesan Error Validasi Login -->
            @if ($errors->any())
                <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-300 text-sm text-red-700">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                        Alamat Email
                    </label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           placeholder="contoh: wali@pesantren.test"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600">
                            Kata Sandi
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs font-medium text-emerald-700 hover:text-emerald-900">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           placeholder="Masukkan kata sandi"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember"
                               class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                        <span class="ml-2 text-xs text-slate-600">Ingat sesi masuk saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-semibold py-3 rounded-xl text-sm shadow-md shadow-emerald-700/20 transition">
                    Masuk ke Sistem
                </button>
            </form>

            <!-- Tombol Bantu Uji Coba Akun Demo (Bisa dihapus saat rilis produksi) -->
            <div class="mt-6 pt-5 border-t border-slate-200">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">
                    Isi Otomatis Akun Demo (Mode Pengujian):
                </p>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" onclick="isiDemo('wali@pesantren.test', 'password123')"
                            class="px-3 py-2 text-xs font-medium rounded-lg border border-slate-200 bg-slate-50 hover:bg-emerald-50 hover:border-emerald-300 text-slate-700 transition">
                        Akun Wali Santri
                    </button>
                    <button type="button" onclick="isiDemo('musyrif@pesantren.test', 'password123')"
                            class="px-3 py-2 text-xs font-medium rounded-lg border border-slate-200 bg-slate-50 hover:bg-emerald-50 hover:border-emerald-300 text-slate-700 transition">
                        Akun Musyrif
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function isiDemo(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    </script>
</body>
</html>