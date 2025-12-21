<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventTypeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Clear existing data to avoid duplicates
        DB::table('event_type')->truncate();
        
        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $eventTypes = [
            [
                'type' => 'Daily Check-in',
                'community_id' => 0,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'type' => 'Weekly Challenge',
                'community_id' => 0,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'type' => 'Monthly Event',
                'community_id' => 0,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'type' => 'Special Event',
                'community_id' => 0,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'type' => 'Beauty Review',
                'community_id' => 1,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('event_type')->insert($eventTypes);
    }
}