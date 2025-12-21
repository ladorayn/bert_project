<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CampaignQuestionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        
        $questions = [
            // Questions for Campaign ID 1 (Beauty Product Review)
            [
                'campaign_id' => 1,
                'question' => 'Berapa jumlah followers Instagram Anda saat ini?',
                'tipe' => 'number',
                'answer' => null,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'campaign_id' => 1,
                'question' => 'Berapa rata-rata engagement rate Instagram Anda dalam 3 bulan terakhir?',
                'tipe' => 'text',
                'answer' => null,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'campaign_id' => 1,
                'question' => 'Apakah Anda pernah melakukan review produk beauty sebelumnya?',
                'tipe' => 'radio',
                'answer' => 'Ya,Tidak',
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'campaign_id' => 1,
                'question' => 'Jenis konten apa yang paling sering Anda buat? (boleh pilih lebih dari 1)',
                'tipe' => 'checkbox',
                'answer' => 'Beauty Review,Fashion,Lifestyle,Food,Travel',
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'campaign_id' => 1,
                'question' => 'Ceritakan pengalaman Anda dalam menggunakan produk skincare/makeup',
                'tipe' => 'textarea',
                'answer' => null,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            
            // Questions for Campaign ID 2 (TikTok Challenge)
            [
                'campaign_id' => 2,
                'question' => 'Berapa jumlah followers TikTok Anda?',
                'tipe' => 'number',
                'answer' => null,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'campaign_id' => 2,
                'question' => 'Seberapa sering Anda posting konten di TikTok?',
                'tipe' => 'radio',
                'answer' => 'Setiap hari,3-4x seminggu,1-2x seminggu,Jarang',
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'campaign_id' => 2,
                'question' => 'Apakah Anda memiliki skincare routine yang konsisten?',
                'tipe' => 'radio',
                'answer' => 'Ya sangat konsisten,Ya cukup konsisten,Kadang-kadang,Tidak',
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('campaign_question')->insert($questions);
    }
}