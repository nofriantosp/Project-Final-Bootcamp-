<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 13. Tabel Ringkasan Progres Per Juz (Untuk Peta Visual 30 Juz di Portal Orang Tua)
        Schema::create('progres_juz_santri', function (Blueprint $table) {
            $table->id('id_progres');
            $table->unsignedBigInteger('id_santri');
            $table->unsignedTinyInteger('nomor_juz'); // 1 - 30
            $table->enum('status_juz', ['Belum', 'Proses_Ziyadah', 'Siap_Ujian', 'Lulus_Tasmi'])->default('Belum');
            $table->decimal('persentase_selesai', 5, 2)->default(0.00);
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_lulus')->nullable();
            $table->date('terakhir_murajaah')->nullable();
            $table->timestamps();

            $table->foreign('id_santri')->references('id_santri')->on('santri')->cascadeOnDelete();
            $table->unique(['id_santri', 'nomor_juz']);
        });

        // 14. Tabel Arsip Rapor Tahfizh Digital
        Schema::create('rapor_tahfizh', function (Blueprint $table) {
            $table->id('id_rapor');
            $table->unsignedBigInteger('id_santri');
            $table->unsignedBigInteger('id_musyrif');
            $table->string('tahun_ajaran', 20);
            $table->enum('semester', ['Ganjil', 'Genap']);
            $table->decimal('total_juz_akhir', 4, 2);
            $table->decimal('nilai_rata_tajwid', 5, 2);
            $table->decimal('nilai_rata_kelancaran', 5, 2);
            $table->text('catatan_musyrif')->nullable();
            $table->string('file_pdf_url')->nullable();
            $table->string('kode_qr_validasi', 100)->unique();
            $table->timestamps();

            $table->foreign('id_santri')->references('id_santri')->on('santri')->cascadeOnDelete();
            $table->foreign('id_musyrif')->references('id_musyrif')->on('musyrif')->restrictOnDelete();
        });

        // 15. Tabel E-Syahadah Digital
        Schema::create('syahadah_digital', function (Blueprint $table) {
            $table->id('id_syahadah');
            $table->unsignedBigInteger('id_ujian');
            $table->unsignedBigInteger('id_santri');
            $table->string('nomor_sertifikat', 100)->unique();
            $table->string('kategori_juz', 50);
            $table->date('tanggal_terbit');
            $table->string('file_pdf_url')->nullable();
            $table->string('kode_qr_validasi', 100)->unique();
            $table->timestamps();

            $table->foreign('id_ujian')->references('id_ujian')->on('ujian_tasmi')->cascadeOnDelete();
            $table->foreign('id_santri')->references('id_santri')->on('santri')->cascadeOnDelete();
        });

        // 16. Tabel Antrean Notifikasi WhatsApp Otomatis ke Wali Santri
        Schema::create('antrean_notifikasi_wa', function (Blueprint $table) {
            $table->id('id_notif');
            $table->unsignedBigInteger('id_wali');
            $table->unsignedBigInteger('id_santri');
            $table->string('nomor_tujuan', 20);
            $table->enum('kategori_pesan', ['Rekap_Mingguan', 'Lulus_Ujian', 'Peringatan_Absensi', 'Pengumuman']);
            $table->text('isi_pesan');
            $table->dateTime('jadwal_kirim');
            $table->enum('status_kirim', ['Pending', 'Terkirim', 'Gagal'])->default('Pending');
            $table->unsignedTinyInteger('jumlah_percobaan')->default(0);
            $table->timestamps();

            $table->foreign('id_wali')->references('id_wali')->on('wali_santri')->cascadeOnDelete();
            $table->foreign('id_santri')->references('id_santri')->on('santri')->cascadeOnDelete();
            $table->index(['status_kirim', 'jadwal_kirim']);
        });

        // 17. Tabel Komunikasi Satu Pintu (Wali <-> Musyrif)
        Schema::create('pesan_wali_musyrif', function (Blueprint $table) {
            $table->id('id_pesan');
            $table->unsignedBigInteger('id_santri');
            $table->unsignedBigInteger('id_wali');
            $table->unsignedBigInteger('id_musyrif');
            $table->enum('pengirim', ['Wali', 'Musyrif']);
            $table->string('subjek', 150);
            $table->text('isi_pesan');
            $table->dateTime('waktu_kirim');
            $table->boolean('sudah_dibaca')->default(false);
            $table->timestamps();

            $table->foreign('id_santri')->references('id_santri')->on('santri')->cascadeOnDelete();
            $table->foreign('id_wali')->references('id_wali')->on('wali_santri')->cascadeOnDelete();
            $table->foreign('id_musyrif')->references('id_musyrif')->on('musyrif')->cascadeOnDelete();
        });

        // 18. Tabel Audit Log Akses Portal Orang Tua
        Schema::create('log_akses_wali', function (Blueprint $table) {
            $table->id('id_log');
            $table->unsignedBigInteger('id_wali');
            $table->unsignedBigInteger('id_santri')->nullable();
            $table->string('aktivitas', 255);
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->dateTime('waktu_akses');
            $table->timestamps();

            $table->foreign('id_wali')->references('id_wali')->on('wali_santri')->cascadeOnDelete();
            $table->foreign('id_santri')->references('id_santri')->on('santri')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_akses_wali');
        Schema::dropIfExists('pesan_wali_musyrif');
        Schema::dropIfExists('antrean_notifikasi_wa');
        Schema::dropIfExists('syahadah_digital');
        Schema::dropIfExists('rapor_tahfizh');
        Schema::dropIfExists('progres_juz_santri');
    }
};
