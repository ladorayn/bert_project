<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionRoleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        
        // Get actual permission IDs from database
        $permissions = DB::table('permissions')->orderBy('permission_id')->get();
        
        if ($permissions->count() < 10) {
            echo "Warning: Not enough permissions found. Please run PermissionsTableSeeder first.\n";
            return;
        }
        
        // Clear existing permission_role data
        DB::table('permission_role')->delete();
        
        // Super Admin - Full access to all permissions
        $superAdminPermissions = [];
        foreach ($permissions as $permission) {
            $superAdminPermissions[] = [
                'permission_id' => $permission->permission_id,
                'role_id' => 1, // Super Admin
                'method_create' => 1,
                'method_read' => 1,
                'method_update' => 1,
                'method_delete' => 1,
                'method_upload' => 1,
                'create_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // Admin - Limited access (exclude Role and Permission management)
        $adminPermissions = [];
        $adminAllowedControllers = ['UserController', 'CommunityController', 'EventController', 'CampaignController', 'ProductController', 'RedeemController', 'ArticleController', 'BannerController'];
        
        foreach ($permissions as $permission) {
            if (in_array($permission->controller, $adminAllowedControllers)) {
                $adminPermissions[] = [
                    'permission_id' => $permission->permission_id,
                    'role_id' => 2, // Admin
                    'method_create' => 1,
                    'method_read' => 1,
                    'method_update' => 1,
                    'method_delete' => 0,
                    'method_upload' => 1,
                    'create_by' => 'system',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        // Manager - Read and limited write access
        $managerPermissions = [];
        $managerAllowedControllers = ['CommunityController', 'EventController', 'CampaignController', 'ProductController', 'RedeemController'];
        
        foreach ($permissions as $permission) {
            if (in_array($permission->controller, $managerAllowedControllers)) {
                $managerPermissions[] = [
                    'permission_id' => $permission->permission_id,
                    'role_id' => 3, // Manager
                    'method_create' => 1,
                    'method_read' => 1,
                    'method_update' => 1,
                    'method_delete' => 0,
                    'method_upload' => 1,
                    'create_by' => 'system',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('permission_role')->insert(array_merge($superAdminPermissions, $adminPermissions, $managerPermissions));
    }
}