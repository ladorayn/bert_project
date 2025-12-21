<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            RolesTableSeeder::class,
            CommunityTableSeeder::class,
            PermissionsTableSeeder::class,
            PermissionRoleTableSeeder::class,
            EventTypeTableSeeder::class,
            CampaignCategoryTableSeeder::class,
            CampaignTypeProjectTableSeeder::class,
            MasterPersonalTableSeeder::class,
            WaGroupTableSeeder::class,
            SettingTableSeeder::class,
            
            // Seeder untuk data geografis
            DaerahProvinsiTableSeeder::class,
            MasterKotaTableSeeder::class,
            
            // Seeder untuk data utama
            UsersTableSeeder::class,
            ProdukTableSeeder::class,
            ArticleTableSeeder::class,
            BannerTableSeeder::class,
            EventTableSeeder::class,
            CampaignTableSeeder::class,
            CampaignQuestionTableSeeder::class,
        ]);
    }
}
