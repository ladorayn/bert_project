<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        
        $permissions = [
            ['name' => 'User Management', 'controller' => 'UserController', 'create_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Role Management', 'controller' => 'RoleController', 'create_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Permission Management', 'controller' => 'PermissionController', 'create_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Community Management', 'controller' => 'CommunityController', 'create_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Event Management', 'controller' => 'EventController', 'create_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Campaign Management', 'controller' => 'CampaignController', 'create_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Product Management', 'controller' => 'ProductController', 'create_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Redeem Management', 'controller' => 'RedeemController', 'create_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Article Management', 'controller' => 'ArticleController', 'create_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Banner Management', 'controller' => 'BannerController', 'create_by' => 'system', 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('permissions')->insert($permissions);
    }
}