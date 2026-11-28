<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Master Qari (Berbagai Syekh & Ustadz Pesantren)
        Schema::create('master_qari', function (Blueprint $table) {
            $table->id('id_qari');
            $table->string('kode_qari', 50)->unique()->nullable(); // Contoh: '01', '02', atau 'ustadz-1'
            $table->string('nama_qari', 150);
            $table->enum('kategori', ['Syekh', 'Ustadz'])->default('Syekh');
            $table->string('asal_atau_riwayat', 150)->nullable(); // Contoh: 'Imam Masjidil Haram • Hafs an Ashim'
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });

        // 2. Tabel Audio MP3 Per Surah untuk Masing-Masing Qari
        Schema::create('audio_surah', function (Blueprint $table) {
            $table->id('id_audio');
            $table->unsignedTinyInteger('id_surah');
            $table->unsignedBigInteger('id_qari');
            $table->enum('sumber_audio', ['url', 'lokal'])->default('url');
            $table->string('file_path_atau_url', 500);
            $table->unsignedInteger('ukuran_file_kb')->nullable();
            $table->timestamps();

            $table->foreign('id_surah')->references('id_surah')->on('master_surah')->cascadeOnDelete();
            $table->foreign('id_qari')->references('id_qari')->on('master_qari')->cascadeOnDelete();
            $table->unique(['id_surah', 'id_qari'], 'unik_surah_qari');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audio_surah');
        Schema::dropIfExists('master_qari');
    }
};
