<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $today = date('Y-m-d');
        
        // Ensure event types exist first
        $eventTypes = [
            ['id' => 1, 'type' => 'Daily Check-in', 'community_id' => 0],
            ['id' => 2, 'type' => 'Weekly Challenge', 'community_id' => 0],
            ['id' => 3, 'type' => 'Monthly Event', 'community_id' => 0],
        ];
        
        foreach ($eventTypes as $eventType) {
            DB::table('event_type')->updateOrInsert(
                ['id' => $eventType['id']],
                [
                    'type' => $eventType['type'],
                    'community_id' => $eventType['community_id'],
                    'created_by' => 'system',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
        
        // Clear existing events using delete instead of truncate
        DB::table('event')->delete();
        
        $events = [
            [
                'name' => 'Daily Check-in Reward',
                'point' => 10,
                'start_date' => $today,
                'end_date' => date('Y-m-d', strtotime('+1 year')),
                'id_type' => 1,
                'community_id' => 0,
                'deskripsi' => 'Dapatkan 10 poin setiap hari dengan check-in harian',
                'is_employee' => 0,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Weekly Beauty Challenge',
                'point' => 100,
                'start_date' => $today,
                'end_date' => date('Y-m-d', strtotime('+4 weeks')),
                'id_type' => 2,
                'community_id' => 1,
                'deskripsi' => 'Tantangan mingguan untuk beauty enthusiast',
                'is_employee' => 0,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Monthly Skincare Review',
                'point' => 500,
                'start_date' => $today,
                'end_date' => date('Y-m-d', strtotime('+1 month')),
                'id_type' => 3,
                'community_id' => 1,
                'deskripsi' => 'Review produk skincare favorit Anda',
                'is_employee' => 0,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('event')->insert($events);
    }
}