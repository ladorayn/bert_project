<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        
        // Insert Super Admin
        DB::table('users')->insert([
            'role_id' => 1,
            'name' => 'Super Administrator',
            'email' => 'superadmin@bert.com',
            'username' => 'superadmin',
            'password' => Hash::make('password123'),
            'status' => 'active',
            'community_id' => 1,
            'point' => 0,
            'created_by' => 'system',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Insert Admin
        DB::table('users')->insert([
            'role_id' => 2,
            'name' => 'Administrator',
            'email' => 'admin@bert.com',
            'username' => 'admin',
            'password' => Hash::make('password123'),
            'status' => 'active',
            'community_id' => 1,
            'point' => 0,
            'created_by' => 'system',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Insert Demo Member
        DB::table('users')->insert([
            'role_id' => 5,
            'name' => 'Demo Member',
            'email' => 'member@bert.com',
            'username' => 'member',
            'password' => Hash::make('password123'),
            'status' => 'active',
            'community_id' => 1,
            'point' => 1000,
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '1990-01-01',
            'area_domisili' => 'Jakarta',
            'provinsi' => 'DKI Jakarta',
            'kota' => 'Jakarta Selatan',
            'created_by' => 'system',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}