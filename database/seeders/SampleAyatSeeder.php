<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SampleAyatSeeder extends Seeder
{
    /**
     * Menyediakan ayat awal (Al-Fatihah, Al-Ikhlas, Al-Falaq, An-Nas) agar fitur baca
     * langsung siap digunakan secara offline sebelum sinkronisasi penuh 6.236 ayat.
     */
    public function run(): void
    {
        $this->call(MasterSurahSeeder::class);

        $ayats = [
            // Surah 1: Al-Fatihah
            ['id_surah' => 1, 'nomor_ayat' => 1, 'juz' => 1, 'halaman_mushaf' => 1, 'teks_arab' => 'بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ', 'teks_latin' => 'Bismillāhir-raḥmānir-raḥīm(i).', 'terjemahan_id' => 'Dengan nama Allah Yang Maha Pengasih lagi Maha Penyayang.'],
            ['id_surah' => 1, 'nomor_ayat' => 2, 'juz' => 1, 'halaman_mushaf' => 1, 'teks_arab' => 'اَلْحَمْدُ لِلّٰهِ رَبِّ الْعٰلَمِيْنَۙ', 'teks_latin' => 'Al-ḥamdu lillāhi rabbil-‘ālamīn(a).', 'terjemahan_id' => 'Segala puji bagi Allah, Tuhan semesta alam,'],
            ['id_surah' => 1, 'nomor_ayat' => 3, 'juz' => 1, 'halaman_mushaf' => 1, 'teks_arab' => 'الرَّحْمٰنِ الرَّحِيْمِۙ', 'teks_latin' => 'Ar-raḥmānir-raḥīm(i).', 'terjemahan_id' => 'Yang Maha Pengasih lagi Maha Penyayang,'],
            ['id_surah' => 1, 'nomor_ayat' => 4, 'juz' => 1, 'halaman_mushaf' => 1, 'teks_arab' => 'مٰلِكِ يَوْمِ الدِّيْنِۗ', 'teks_latin' => 'Māliki yaumid-dīn(i).', 'terjemahan_id' => 'Pemilik hari Pembalasan.'],
            ['id_surah' => 1, 'nomor_ayat' => 5, 'juz' => 1, 'halaman_mushaf' => 1, 'teks_arab' => 'اِيَّاكَ نَعْبُدُ وَاِيَّاكَ نَسْتَعِيْنُۗ', 'teks_latin' => 'Iyyāka na‘budu wa iyyāka nasta‘īn(u).', 'terjemahan_id' => 'Hanya kepada Engkaulah kami menyembah dan hanya kepada Engkaulah kami memohon pertolongan.'],
            ['id_surah' => 1, 'nomor_ayat' => 6, 'juz' => 1, 'halaman_mushaf' => 1, 'teks_arab' => 'اِهْدِنَا الصِّرَاطَ الْمُسْتَقِيْمَۙ', 'teks_latin' => 'Ihdinaṣ-ṣirāṭal-mustaqīm(a).', 'terjemahan_id' => 'Bimbinglah kami ke jalan yang lurus,'],
            ['id_surah' => 1, 'nomor_ayat' => 7, 'juz' => 1, 'halaman_mushaf' => 1, 'teks_arab' => 'صِرَاطَ الَّذِيْنَ اَنْعَمْتَ عَلَيْهِمْ ەۙ غَيْرِ الْمَغْضُوْبِ عَلَيْهِمْ وَلَا الضَّاۤلِّيْنَ', 'teks_latin' => 'Ṣirāṭal-lażīna an‘amta ‘alaihim, gairil-magḍūbi ‘alaihim wa laḍ-ḍāllīn(a).', 'terjemahan_id' => '(yaitu) jalan orang-orang yang telah Engkau beri nikmat kepadanya, bukan (jalan) mereka yang dimurkai, dan bukan (pula jalan) mereka yang sesat.'],

            // Surah 112: Al-Ikhlas
            ['id_surah' => 112, 'nomor_ayat' => 1, 'juz' => 30, 'halaman_mushaf' => 604, 'teks_arab' => 'قُلْ هُوَ اللّٰهُ اَحَدٌۚ', 'teks_latin' => 'Qul huwallāhu aḥad(un).', 'terjemahan_id' => 'Katakanlah (Nabi Muhammad), "Dialah Allah, Yang Maha Esa.'],
            ['id_surah' => 112, 'nomor_ayat' => 2, 'juz' => 30, 'halaman_mushaf' => 604, 'teks_arab' => 'اَللّٰهُ الصَّمَدُۚ', 'teks_latin' => 'Allāhuṣ-ṣamad(u).', 'terjemahan_id' => 'Allah tempat meminta segala sesuatu.'],
            ['id_surah' => 112, 'nomor_ayat' => 3, 'juz' => 30, 'halaman_mushaf' => 604, 'teks_arab' => 'لَمْ يَلِدْ وَلَمْ يُوْلَدْۙ', 'teks_latin' => 'Lam yalid wa lam yūlad.', 'terjemahan_id' => 'Dia tidak beranak dan tidak pula diperanakkan'],
            ['id_surah' => 112, 'nomor_ayat' => 4, 'juz' => 30, 'halaman_mushaf' => 604, 'teks_arab' => 'وَلَمْ يَكُنْ لَّهٗ كُفُوًا اَحَدٌ', 'teks_latin' => 'Wa lam yakul lahū kufuwan aḥad(un).', 'terjemahan_id' => 'serta tidak ada sesuatu pun yang setara dengan-Nya."'],

            // Surah 113: Al-Falaq
            ['id_surah' => 113, 'nomor_ayat' => 1, 'juz' => 30, 'halaman_mushaf' => 604, 'teks_arab' => 'قُلْ اَعُوْذُ بِرَبِّ الْفَلَقِۙ', 'teks_latin' => 'Qul a‘ūżu birabbil-falaq(i).', 'terjemahan_id' => 'Katakanlah (Nabi Muhammad), "Aku berlindung kepada Tuhan yang (menjaga) fajar (subuh)'],
            ['id_surah' => 113, 'nomor_ayat' => 2, 'juz' => 30, 'halaman_mushaf' => 604, 'teks_arab' => 'مِنْ شَرِّ مَا خَلَقَۙ', 'teks_latin' => 'Min syarri mā khalaq(a).', 'terjemahan_id' => 'dari kejahatan (makhluk yang) Dia ciptakan,'],
            ['id_surah' => 113, 'nomor_ayat' => 3, 'juz' => 30, 'halaman_mushaf' => 604, 'teks_arab' => 'وَمِنْ شَرِّ غَاسِقٍ اِذَا وَقَبَۙ', 'teks_latin' => 'Wa min syarri gāsiqin iżā waqab(a).', 'terjemahan_id' => 'dari kejahatan malam apabila telah gelap gulita,'],
            ['id_surah' => 113, 'nomor_ayat' => 4, 'juz' => 30, 'halaman_mushaf' => 604, 'teks_arab' => 'وَمِنْ شَرِّ النَّفّٰثٰتِ فِى الْعُقَدِۙ', 'teks_latin' => 'Wa min syarrin-naffāṡāti fil-‘uqad(i).', 'terjemahan_id' => 'dari kejahatan perempuan-perempuan (penyihir) yang meniup pada buhul-buhul (talinya),'],
            ['id_surah' => 113, 'nomor_ayat' => 5, 'juz' => 30, 'halaman_mushaf' => 604, 'teks_arab' => 'وَمِنْ شَرِّ حَاسِدٍ اِذَا حَسَدَ', 'teks_latin' => 'Wa min syarri ḥāsidin iżā ḥasad(a).', 'terjemahan_id' => 'dan dari kejahatan orang yang dengki apabila dia dengki."'],

            // Surah 114: An-Nas
            ['id_surah' => 114, 'nomor_ayat' => 1, 'juz' => 30, 'halaman_mushaf' => 604, 'teks_arab' => 'قُلْ اَعُوْذُ بِرَبِّ النَّاسِۙ', 'teks_latin' => 'Qul a‘ūżu birabbin-nās(i).', 'terjemahan_id' => 'Katakanlah (Nabi Muhammad), "Aku berlindung kepada Tuhan manusia,'],
            ['id_surah' => 114, 'nomor_ayat' => 2, 'juz' => 30, 'halaman_mushaf' => 604, 'teks_arab' => 'مَلِكِ النَّاسِۙ', 'teks_latin' => 'Malikin-nās(i).', 'terjemahan_id' => 'raja manusia,'],
            ['id_surah' => 114, 'nomor_ayat' => 3, 'juz' => 30, 'halaman_mushaf' => 604, 'teks_arab' => 'اِلٰهِ النَّاسِۙ', 'teks_latin' => 'Ilāhin-nās(i).', 'terjemahan_id' => 'sembahan manusia'],
            ['id_surah' => 114, 'nomor_ayat' => 4, 'juz' => 30, 'halaman_mushaf' => 604, 'teks_arab' => 'مِنْ شَرِّ الْوَسْوَاسِ ەۙ الْخَنَّاسِۖ', 'teks_latin' => 'Min syarril-waswāsil-khannās(i).', 'terjemahan_id' => 'dari kejahatan (setan) pembisik yang bersembunyi'],
            ['id_surah' => 114, 'nomor_ayat' => 5, 'juz' => 30, 'halaman_mushaf' => 604, 'teks_arab' => 'الَّذِيْ يُوَسْوِسُ فِيْ صُدُوْرِ النَّاسِۙ', 'teks_latin' => 'Allażī yuwaswisu fī ṣudūrin-nās(i).', 'terjemahan_id' => 'yang membisikkan (kejahatan) ke dalam dada manusia,'],
            ['id_surah' => 114, 'nomor_ayat' => 6, 'juz' => 30, 'halaman_mushaf' => 604, 'teks_arab' => 'مِنَ الْجِنَّةِ وَالنَّاسِ', 'teks_latin' => 'Minal-jinnati wan-nās(i).', 'terjemahan_id' => 'dari (golongan) jin dan manusia."'],
        ];

        DB::table('master_ayat')->upsert(
            $ayats,
            ['id_surah', 'nomor_ayat'],
            ['teks_arab', 'teks_latin', 'terjemahan_id', 'juz', 'halaman_mushaf']
        );
    }
}
