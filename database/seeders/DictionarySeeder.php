<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DictionarySeeder extends Seeder
{
    public function run()
    {
        $words = [
            [
                'term' => 'namaste',
                'arti' => 'Salam hormat dalam bahasa Sanskrit yang berarti "saya membungkuk kepada Anda"',
                'sumber' => 'Sanskrit Dictionary'
            ],
            [
                'term' => 'dharma',
                'arti' => 'Hukum moral atau agama, kewajiban, kebenaran, kebajikan dalam ajaran Hindu dan Buddha',
                'sumber' => 'Sanskrit Dictionary'
            ],
            [
                'term' => 'karma',
                'arti' => 'Hukum sebab-akibat, perbuatan dan konsekuensinya dalam kehidupan',
                'sumber' => 'Sanskrit Dictionary'
            ],
            [
                'term' => 'hindu',
                'arti' => 'Agama dan filosofi yang berasal dari India, mencakup berbagai tradisi dan keyakinan',
                'sumber' => 'Encyclopedia'
            ],
            [
                'term' => 'yoga',
                'arti' => 'Praktik spiritual dan fisik yang bertujuan untuk menyatukan tubuh, pikiran, dan jiwa',
                'sumber' => 'Sanskrit Dictionary'
            ],
            [
                'term' => 'mantra',
                'arti' => 'Suara, suku kata, kata, atau sekelompok kata yang dianggap memiliki kekuatan spiritual',
                'sumber' => 'Sanskrit Dictionary'
            ],
            [
                'term' => 'nirvana',
                'arti' => 'Keadaan pembebasan sempurna dari penderitaan dan siklus kelahiran kembali',
                'sumber' => 'Buddhist Dictionary'
            ],
            [
                'term' => 'avatar',
                'arti' => 'Inkarnasi atau penjelmaan dari dewa dalam bentuk manusia atau hewan',
                'sumber' => 'Hindu Mythology'
            ],
            [
                'term' => 'vedas',
                'arti' => 'Kumpulan teks suci Hindu kuno yang berisi himne, doa, dan ritual',
                'sumber' => 'Hindu Scripture'
            ],
            [
                'term' => 'ramayana',
                'arti' => 'Epik Hindu kuno yang menceritakan kisah Rama dan Sita',
                'sumber' => 'Sanskrit Literature'
            ],
            [
                'term' => 'mahabharata',
                'arti' => 'Epik Sanskrit terpanjang yang mencakup kisah Kurukshetra dan ajaran Bhagavad Gita',
                'sumber' => 'Sanskrit Literature'
            ],
            [
                'term' => 'brahman',
                'arti' => 'Realitas tertinggi atau jiwa universal dalam filosofi Hindu',
                'sumber' => 'Hindu Philosophy'
            ]
        ];

        foreach ($words as $word) {
            DB::table('dictionaries')->insert($word);
        }
    }
}