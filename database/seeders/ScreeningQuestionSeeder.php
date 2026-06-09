<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScreeningQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            ['no_pertanyaan' => 1,  'kategori' => 'keluhan',   'pertanyaan' => 'Apakah Anda mengalami batuk lebih dari 2 minggu?', 'bobot' => 3],
            ['no_pertanyaan' => 2,  'kategori' => 'keluhan',   'pertanyaan' => 'Apakah Anda pernah batuk berdarah atau berdahak darah?', 'bobot' => 4],
            ['no_pertanyaan' => 3,  'kategori' => 'keluhan',   'pertanyaan' => 'Apakah Anda mengalami demam yang tidak kunjung sembuh lebih dari 1 minggu?', 'bobot' => 2],
            ['no_pertanyaan' => 4,  'kategori' => 'keluhan',   'pertanyaan' => 'Apakah Anda sering berkeringat di malam hari tanpa aktivitas fisik?', 'bobot' => 2],
            ['no_pertanyaan' => 5,  'kategori' => 'keluhan',   'pertanyaan' => 'Apakah Anda mengalami penurunan berat badan tanpa sebab yang jelas?', 'bobot' => 2],
            ['no_pertanyaan' => 6,  'kategori' => 'keluhan',   'pertanyaan' => 'Apakah nafsu makan Anda menurun drastis belakangan ini?', 'bobot' => 1],
            ['no_pertanyaan' => 7,  'kategori' => 'keluhan',   'pertanyaan' => 'Apakah Anda merasa sesak napas?', 'bobot' => 2],
            ['no_pertanyaan' => 8,  'kategori' => 'keluhan',   'pertanyaan' => 'Apakah Anda merasakan nyeri dada saat batuk atau menarik napas?', 'bobot' => 1],
            ['no_pertanyaan' => 9,  'kategori' => 'informasi', 'pertanyaan' => 'Apakah Anda pernah tinggal serumah atau kontak erat dengan penderita TBC?', 'bobot' => 3],
            ['no_pertanyaan' => 10, 'kategori' => 'informasi', 'pertanyaan' => 'Apakah Anda memiliki riwayat penyakit diabetes mellitus?', 'bobot' => 2],
            ['no_pertanyaan' => 11, 'kategori' => 'informasi', 'pertanyaan' => 'Apakah Anda memiliki riwayat penyakit HIV/AIDS?', 'bobot' => 3],
            ['no_pertanyaan' => 12, 'kategori' => 'informasi', 'pertanyaan' => 'Apakah Anda memiliki kebiasaan merokok?', 'bobot' => 1],
            ['no_pertanyaan' => 13, 'kategori' => 'informasi', 'pertanyaan' => 'Apakah Anda tinggal di lingkungan padat atau kumuh?', 'bobot' => 1],
            ['no_pertanyaan' => 14, 'kategori' => 'informasi', 'pertanyaan' => 'Apakah Anda pernah menjalani pengobatan TBC sebelumnya?', 'bobot' => 2],
            ['no_pertanyaan' => 15, 'kategori' => 'informasi', 'pertanyaan' => 'Apakah daya tahan tubuh Anda cenderung rendah (sering sakit)?', 'bobot' => 1],
            ['no_pertanyaan' => 16, 'kategori' => 'informasi', 'pertanyaan' => 'Apakah Anda bekerja di fasilitas kesehatan?', 'bobot' => 1],
        ];

        foreach ($questions as $q) {
            DB::table('pertanyaan_skrining')->updateOrInsert(
                ['no_pertanyaan' => $q['no_pertanyaan']],
                [
                    'kategori' => $q['kategori'],
                    'pertanyaan' => $q['pertanyaan'],
                    'bobot' => $q['bobot'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
