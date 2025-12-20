<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Insert a test admin user
        DB::table('users')->insert([
            'name' => 'Test Admin',
            'username' => 'admin',
            'email' => 'admin@test.com',
            'password' => password_hash('password', PASSWORD_DEFAULT),
            'role_id' => 1, // Administrator role
            'community_id' => 1,
            'status' => 'active',
            'created_by' => 'system',
            'updated_by' => 'system',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}