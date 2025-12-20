<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Insert sample roles
        DB::table('roles')->insert([
            [
                'name' => 'Administrator',
                'description' => 'Full system access and administration privileges',
                'status' => 'active',
                'created_by' => 'system',
                'updated_by' => 'system',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Manager',
                'description' => 'Management level access with limited administrative privileges',
                'status' => 'active',
                'created_by' => 'system',
                'updated_by' => 'system',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'User',
                'description' => 'Standard user access with basic privileges',
                'status' => 'active',
                'created_by' => 'system',
                'updated_by' => 'system',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Community Manager',
                'description' => 'Community management and moderation privileges',
                'status' => 'active',
                'created_by' => 'system',
                'updated_by' => 'system',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

        // Insert sample communities
        DB::table('community')->insert([
            [
                'id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 2,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 3,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}