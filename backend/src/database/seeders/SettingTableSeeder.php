<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        
        $settings = [
            [
                'hari_redeem' => 'Senin',
                'hari_redeem2' => 'Jumat',
                'delay_redeem' => 7, // 7 hari
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('setting')->insert($settings);
    }
}