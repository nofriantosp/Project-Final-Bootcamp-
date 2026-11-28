<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Modifikasi tabel users bawaan Laravel untuk Role-Based Access Control
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username', 50)->unique()->nullable()->after('name');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'musyrif', 'penguji', 'wali', 'pimpinan'])
                      ->default('wali')
                      ->after('password');
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
        });

        // 2. Tabel Master Surah (1 - 114)
        Schema::create('master_surah', function (Blueprint $table) {
            $table->unsignedTinyInteger('id_surah')->primary(); // 1 s/d 114
            $table->string('nama_surah', 100);
            $table->string('nama_arab', 100)->nullable();
            $table->unsignedSmallInteger('jumlah_ayat');
            $table->unsignedTinyInteger('juz_awal');
            $table->unsignedTinyInteger('juz_akhir');
        });

        // 3. Tabel Wali Santri (Orang Tua)
        Schema::create('wali_santri', function (Blueprint $table) {
            $table->id('id_wali');
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
            $table->string('nik_wali', 20)->nullable();
            $table->string('nama_lengkap', 150);
            $table->enum('hubungan', ['Ayah', 'Ibu', 'Wali'])->default('Ayah');
            $table->string('no_whatsapp', 20)->unique();
            $table->string('email', 150)->nullable();
            $table->text('alamat')->nullable();
            $table->string('pekerjaan', 100)->nullable();
            $table->boolean('status_verifikasi')->default(true);
            $table->timestamps();
        });

        // 4. Tabel Santri
        Schema::create('santri', function (Blueprint $table) {
            $table->id('id_santri');
            $table->string('nis', 30)->unique();
            $table->string('nama_lengkap', 150);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->enum('jenjang', ['MTs', 'MA', 'Takhassus'])->default('MTs');
            $table->year('angkatan');
            $table->decimal('total_juz_tercapai', 4, 2)->default(0.00);
            $table->enum('status_santri', ['Aktif', 'Lulus', 'Pindah'])->default('Aktif');
            $table->timestamps();
        });

        // 5. Tabel Relasi Wali <-> Santri (Many-to-Many untuk Multi-Anak & Multi-Wali)
        Schema::create('relasi_wali_santri', function (Blueprint $table) {
            $table->id('id_relasi');
            $table->unsignedBigInteger('id_wali');
            $table->unsignedBigInteger('id_santri');
            $table->enum('hak_akses', ['Utama', 'Pendamping'])->default('Utama');
            $table->boolean('terima_notif_wa')->default(true);
            $table->timestamps();

            $table->foreign('id_wali')->references('id_wali')->on('wali_santri')->cascadeOnDelete();
            $table->foreign('id_santri')->references('id_santri')->on('santri')->cascadeOnDelete();
            $table->unique(['id_wali', 'id_santri']);
        });

        // 6. Tabel Musyrif / Muhaffizh & Penguji
        Schema::create('musyrif', function (Blueprint $table) {
            $table->id('id_musyrif');
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
            $table->string('nip', 30)->unique()->nullable();
            $table->string('nama_musyrif', 150);
            $table->string('no_hp', 20)->nullable();
            $table->string('spesialisasi_qiraah', 100)->default('Hafs an Ashim');
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });

        // 7. Tabel Halaqah
        Schema::create('halaqah', function (Blueprint $table) {
            $table->id('id_halaqah');
            $table->unsignedBigInteger('id_musyrif');
            $table->string('nama_halaqah', 100);
            $table->string('tahun_ajaran', 20); // Contoh: 2026/2027
            $table->enum('kategori_tingkat', ['Pemula', 'Menengah', 'Lanjutan'])->default('Pemula');
            $table->unsignedTinyInteger('kuota_maksimal')->default(15);
            $table->timestamps();

            $table->foreign('id_musyrif')->references('id_musyrif')->on('musyrif')->restrictOnDelete();
        });

        // 8. Tabel Anggota Halaqah (Pivot Riwayat Mutasi Halaqah)
        Schema::create('anggota_halaqah', function (Blueprint $table) {
            $table->id('id_anggota');
            $table->unsignedBigInteger('id_halaqah');
            $table->unsignedBigInteger('id_santri');
            $table->date('tanggal_masuk');
            $table->date('tanggal_keluar')->nullable();
            $table->enum('status_anggota', ['Aktif', 'Mutasi'])->default('Aktif');
            $table->timestamps();

            $table->foreign('id_halaqah')->references('id_halaqah')->on('halaqah')->cascadeOnDelete();
            $table->foreign('id_santri')->references('id_santri')->on('santri')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota_halaqah');
        Schema::dropIfExists('halaqah');
        Schema::dropIfExists('musyrif');
        Schema::dropIfExists('relasi_wali_santri');
        Schema::dropIfExists('santri');
        Schema::dropIfExists('wali_santri');
        Schema::dropIfExists('master_surah');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'role', 'is_active']);
        });
    }
};
