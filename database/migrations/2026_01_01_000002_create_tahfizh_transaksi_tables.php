<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 9. Tabel Absensi Halaqah
        Schema::create('absensi_halaqah', function (Blueprint $table) {
            $table->id('id_absensi');
            $table->unsignedBigInteger('id_santri');
            $table->unsignedBigInteger('id_halaqah');
            $table->unsignedBigInteger('id_musyrif');
            $table->date('tanggal');
            $table->enum('sesi_waktu', ['Subuh', 'Ashar', 'Maghrib']);
            $table->enum('status_kehadiran', ['Hadir', 'Sakit', 'Izin', 'Alfa'])->default('Hadir');
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();

            $table->foreign('id_santri')->references('id_santri')->on('santri')->cascadeOnDelete();
            $table->foreign('id_halaqah')->references('id_halaqah')->on('halaqah')->cascadeOnDelete();
            $table->foreign('id_musyrif')->references('id_musyrif')->on('musyrif')->restrictOnDelete();
            $table->unique(['id_santri', 'tanggal', 'sesi_waktu'], 'unik_absensi_sesi');
        });

        // 10. Tabel Setoran Hafalan (Ziyadah & Muraja'ah)
        Schema::create('setoran_hafalan', function (Blueprint $table) {
            $table->id('id_setoran');
            $table->unsignedBigInteger('id_santri');
            $table->unsignedBigInteger('id_musyrif');
            $table->unsignedTinyInteger('id_surah_mulai');
            $table->unsignedTinyInteger('id_surah_selesai');
            $table->dateTime('waktu_setoran');
            $table->enum('jenis_setoran', ['Ziyadah', 'Murajaah']);
            $table->unsignedSmallInteger('ayat_mulai');
            $table->unsignedSmallInteger('ayat_selesai');
            $table->unsignedSmallInteger('halaman_mushaf')->nullable(); // 1 - 604
            $table->unsignedTinyInteger('juz'); // 1 - 30
            $table->enum('predikat', ['Mumtaz', 'Jayyid Jiddan', 'Jayyid', 'Maqbul', 'Mengulang']);
            $table->text('catatan_evaluasi')->nullable();
            $table->timestamps();

            $table->foreign('id_santri')->references('id_santri')->on('santri')->cascadeOnDelete();
            $table->foreign('id_musyrif')->references('id_musyrif')->on('musyrif')->restrictOnDelete();
            $table->foreign('id_surah_mulai')->references('id_surah')->on('master_surah');
            $table->foreign('id_surah_selesai')->references('id_surah')->on('master_surah');
            $table->index(['id_santri', 'waktu_setoran']);
        });

        // 11. Tabel Ujian Tasmi' / Kenaikan Juz
        Schema::create('ujian_tasmi', function (Blueprint $table) {
            $table->id('id_ujian');
            $table->unsignedBigInteger('id_santri');
            $table->unsignedBigInteger('id_penguji'); // Merujuk ke tabel musyrif (tim lajnah penguji)
            $table->date('tanggal_ujian');
            $table->enum('kategori_ujian', ['Per_Juz', 'Kelipatan_5_Juz', 'Khatam_30_Juz']);
            $table->string('juz_diuji', 50); // Contoh: "Juz 30" atau "Juz 1-5"
            $table->unsignedTinyInteger('nilai_kelancaran');
            $table->unsignedTinyInteger('nilai_tajwid');
            $table->unsignedTinyInteger('nilai_fashahah');
            $table->decimal('nilai_akhir', 5, 2);
            $table->enum('status_lulus', ['Lulus', 'Mengulang']);
            $table->string('nomor_syahadah', 100)->nullable()->unique();
            $table->timestamps();

            $table->foreign('id_santri')->references('id_santri')->on('santri')->cascadeOnDelete();
            $table->foreign('id_penguji')->references('id_musyrif')->on('musyrif')->restrictOnDelete();
        });

        // 12. Tabel Target Kurikulum Semester
        Schema::create('target_kurikulum', function (Blueprint $table) {
            $table->id('id_target');
            $table->unsignedBigInteger('id_santri');
            $table->string('tahun_ajaran', 20);
            $table->enum('semester', ['Ganjil', 'Genap']);
            $table->decimal('target_juz_semester', 4, 2);
            $table->decimal('realisasi_juz', 4, 2)->default(0.00);
            $table->enum('status_ketercapaian', ['Tercapai', 'Belum Tercapai'])->default('Belum Tercapai');
            $table->timestamps();

            $table->foreign('id_santri')->references('id_santri')->on('santri')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('target_kurikulum');
        Schema::dropIfExists('ujian_tasmi');
        Schema::dropIfExists('setoran_hafalan');
        Schema::dropIfExists('absensi_halaqah');
    }
};
