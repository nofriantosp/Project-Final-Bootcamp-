<?php

namespace App\Http\Middleware;

use App\Models\WaliSantri;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureWaliHasAccessToSantri
{
    /**
     * Memastikan orang tua yang login hanya bisa mengakses data anak yang terdaftar
     * pada tabel relasi_wali_santri (mencegah celah IDOR).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->role !== 'wali') {
            abort(403, 'Akses khusus Wali Santri.');
        }

        $wali = WaliSantri::where('id_user', $user->id)->first();
        if (!$wali) {
            abort(403, 'Profil Wali Santri belum terhubung.');
        }

        $idSantri = $request->route('id_santri') ?? $request->input('id_santri');

        if ($idSantri) {
            $hasAccess = $wali->anakSantri()->where('santri.id_santri', $idSantri)->exists();
            if (!$hasAccess) {
                abort(403, 'Anda tidak memiliki otorisasi untuk melihat data santri ini.');
            }
        }

        // Sisipkan objek $wali ke request agar mudah digunakan di controller
        $request->attributes->set('wali_aktif', $wali);

        return $next($request);
    }
}
