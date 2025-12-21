<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CampaignCategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        
        $categories = [
            ['category' => 'Beauty', 'created_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['category' => 'Skincare', 'created_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['category' => 'Makeup', 'created_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['category' => 'Fashion', 'created_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['category' => 'Lifestyle', 'created_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['category' => 'Food & Beverage', 'created_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['category' => 'Health', 'created_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['category' => 'Technology', 'created_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('campaign_category')->insert($categories);
    }
}