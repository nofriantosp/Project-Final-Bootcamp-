<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Halaqah (jika belum tersedia di database)
        if (!Schema::hasTable('halaqah')) {
            Schema::create('halaqah', function (Blueprint $table) {
                $table->id('id_halaqah');
                $table->string('nama_halaqah', 120);
                $table->unsignedBigInteger('id_musyrif')->nullable()->index();
                $table->string('jadwal_setoran', 100)->nullable(); // Contoh: Ba'da Subuh & Maghrib
                $table->timestamps();
            });
        }

        // 2. Tabel Santri (buat jika belum ada, atau lengkapi kolom jika sudah ada)
        if (!Schema::hasTable('santri')) {
            Schema::create('santri', function (Blueprint $table) {
                $table->id('id_santri');
                $table->string('nis', 30)->unique();
                $table->string('nama_santri', 150);
                $table->enum('jenis_kelamin', ['L', 'P'])->default('L');
                $table->date('tanggal_lahir')->nullable();
                $table->text('alamat')->nullable();
                $table->unsignedBigInteger('id_halaqah')->nullable()->index();
                $table->unsignedBigInteger('id_musyrif')->nullable()->index();
                $table->unsignedBigInteger('id_wali')->nullable()->index();
                $table->unsignedTinyInteger('target_juz')->default(30);
                $table->boolean('status_aktif')->default(true);
                $table->timestamps();
            });
        } else {
            Schema::table('santri', function (Blueprint $table) {
                if (!Schema::hasColumn('santri', 'nis')) {
                    $table->string('nis', 30)->nullable()->unique();
                }
                if (!Schema::hasColumn('santri', 'nama_santri')) {
                    $table->string('nama_santri', 150)->nullable();
                }
                if (!Schema::hasColumn('santri', 'jenis_kelamin')) {
                    $table->enum('jenis_kelamin', ['L', 'P'])->default('L');
                }
                if (!Schema::hasColumn('santri', 'tanggal_lahir')) {
                    $table->date('tanggal_lahir')->nullable();
                }
                if (!Schema::hasColumn('santri', 'alamat')) {
                    $table->text('alamat')->nullable();
                }
                if (!Schema::hasColumn('santri', 'id_halaqah')) {
                    $table->unsignedBigInteger('id_halaqah')->nullable()->index();
                }
                if (!Schema::hasColumn('santri', 'id_musyrif')) {
                    $table->unsignedBigInteger('id_musyrif')->nullable()->index();
                }
                if (!Schema::hasColumn('santri', 'id_wali')) {
                    $table->unsignedBigInteger('id_wali')->nullable()->index();
                }
                if (!Schema::hasColumn('santri', 'target_juz')) {
                    $table->unsignedTinyInteger('target_juz')->default(30);
                }
                if (!Schema::hasColumn('santri', 'status_aktif')) {
                    $table->boolean('status_aktif')->default(true);
                }
            });
        }

        // 3. Tabel Absensi Santri Per Sesi Halaqah
        if (!Schema::hasTable('absensi_santri')) {
            Schema::create('absensi_santri', function (Blueprint $table) {
                $table->id('id_absensi');
                $table->unsignedBigInteger('id_santri')->index();
                $table->unsignedBigInteger('id_musyrif')->nullable()->index();
                $table->date('tanggal_absensi');
                $table->string('sesi_halaqah', 30)->default('Subuh'); // Subuh, Dzuhur, Ashar, Maghrib, Isya
                $table->enum('status_kehadiran', ['Hadir', 'Izin', 'Sakit', 'Alpa'])->default('Hadir');
                $table->string('keterangan', 255)->nullable();
                $table->unsignedBigInteger('dicatat_oleh')->nullable();
                $table->timestamps();

                $table->unique(['id_santri', 'tanggal_absensi', 'sesi_halaqah'], 'unik_absensi_santri_sesi');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi_santri');
    }
};
