<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Lengkapi kolom arti_surah & tempat_turun pada tabel master_surah
        Schema::table('master_surah', function (Blueprint $table) {
            if (!Schema::hasColumn('master_surah', 'arti_surah')) {
                $table->string('arti_surah', 150)->nullable()->after('nama_arab');
            }
            if (!Schema::hasColumn('master_surah', 'tempat_turun')) {
                $table->enum('tempat_turun', ['Makkiyah', 'Madaniyah'])->default('Makkiyah')->after('arti_surah');
            }
        });

        // 2. Tabel Master Ayat (6.236 Ayat Al-Qur'an: Teks Arab, Latin, Terjemahan Indonesia)
        Schema::create('master_ayat', function (Blueprint $table) {
            $table->id('id_ayat');
            $table->unsignedTinyInteger('id_surah');
            $table->unsignedSmallInteger('nomor_ayat');
            $table->text('teks_arab');
            $table->text('teks_latin')->nullable();
            $table->text('terjemahan_id');
            $table->unsignedTinyInteger('juz')->nullable();
            $table->unsignedSmallInteger('halaman_mushaf')->nullable();

            $table->foreign('id_surah')->references('id_surah')->on('master_surah')->cascadeOnDelete();
            $table->unique(['id_surah', 'nomor_ayat'], 'unik_surah_ayat');
            $table->index('juz');
        });

        // 3. Tabel Bookmark / Penanda Terakhir Baca Al-Qur'an
        Schema::create('bookmark_bacaan', function (Blueprint $table) {
            $table->id('id_bookmark');
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('id_surah');
            $table->unsignedSmallInteger('nomor_ayat');
            $table->string('catatan', 255)->nullable();
            $table->boolean('is_terakhir_baca')->default(true);
            $table->timestamps();

            $table->foreign('id_surah')->references('id_surah')->on('master_surah')->cascadeOnDelete();
            $table->unique(['id_user', 'id_surah', 'nomor_ayat'], 'unik_user_bookmark');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookmark_bacaan');
        Schema::dropIfExists('master_ayat');

        Schema::table('master_surah', function (Blueprint $table) {
            $table->dropColumn(['arti_surah', 'tempat_turun']);
        });
    }
};
