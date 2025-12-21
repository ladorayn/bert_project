<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BannerTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        
        $banners = [
            [
                'location' => 'home_top',
                'image' => 'banner-home-1.jpg',
                'link' => 'https://example.com/promo-1',
                'priority' => 1,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'location' => 'home_middle',
                'image' => 'banner-home-2.jpg',
                'link' => 'https://example.com/promo-2',
                'priority' => 2,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'location' => 'sidebar',
                'image' => 'banner-sidebar.jpg',
                'link' => 'https://example.com/campaign-special',
                'priority' => 1,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('banner')->insert($banners);
    }
}