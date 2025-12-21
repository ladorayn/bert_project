<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        
        // Clear existing data using delete instead of truncate
        DB::table('roles')->delete();
        
        $roles = [
            [
                'name' => 'Super Admin',
                'description' => 'Super Administrator dengan akses penuh',
                'create_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Admin',
                'description' => 'Administrator sistem',
                'create_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Manager',
                'description' => 'Manager komunitas',
                'create_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Staff',
                'description' => 'Staff operasional',
                'create_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Member',
                'description' => 'Member komunitas',
                'create_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('roles')->insert($roles);
    }
}