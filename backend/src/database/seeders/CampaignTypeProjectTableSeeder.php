<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CampaignTypeProjectTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        
        $typeProjects = [
            ['type_project' => 'Instagram Post', 'created_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['type_project' => 'Instagram Story', 'created_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['type_project' => 'Instagram Reels', 'created_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['type_project' => 'TikTok Video', 'created_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['type_project' => 'YouTube Video', 'created_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['type_project' => 'Blog Review', 'created_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['type_project' => 'Live Shopping', 'created_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('campaign_type_project')->insert($typeProjects);
    }
}