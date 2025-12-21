<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterPersonalTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $personalTypes = [
            ['personal' => 'Nano Influencer (1K-10K)'],
            ['personal' => 'Micro Influencer (10K-100K)'],
            ['personal' => 'Macro Influencer (100K-1M)'],
            ['personal' => 'Mega Influencer (1M+)'],
            ['personal' => 'Celebrity'],
            ['personal' => 'Content Creator'],
            ['personal' => 'Blogger'],
            ['personal' => 'Vlogger'],
            ['personal' => 'Beauty Enthusiast'],
            ['personal' => 'Mom Blogger'],
            ['personal' => 'Lifestyle Blogger'],
            ['personal' => 'Fashion Blogger'],
        ];

        DB::table('master_personal')->insert($personalTypes);
    }
}