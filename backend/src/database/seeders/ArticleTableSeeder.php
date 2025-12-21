<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArticleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        
        $articles = [
            [
                'title' => 'Tips Skincare untuk Pemula',
                'link' => 'https://example.com/tips-skincare-pemula',
                'image' => 'skincare-tips.jpg',
                'priority' => 1,
                'flag' => 1,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => '10 Makeup Look untuk Sehari-hari',
                'link' => 'https://example.com/makeup-look-sehari-hari',
                'image' => 'makeup-daily.jpg',
                'priority' => 2,
                'flag' => 1,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Cara Memilih Produk Sesuai Jenis Kulit',
                'link' => 'https://example.com/pilih-produk-jenis-kulit',
                'image' => 'skin-type.jpg',
                'priority' => 3,
                'flag' => 1,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Trend Beauty 2024',
                'link' => 'https://example.com/trend-beauty-2024',
                'image' => 'beauty-trend.jpg',
                'priority' => 4,
                'flag' => 1,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('article')->insert($articles);
    }
}