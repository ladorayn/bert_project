<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterKotaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        
        $cities = [
            // DKI Jakarta
            ['city' => 'Jakarta Pusat', 'province' => 'DKI Jakarta', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Jakarta Utara', 'province' => 'DKI Jakarta', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Jakarta Barat', 'province' => 'DKI Jakarta', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Jakarta Selatan', 'province' => 'DKI Jakarta', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Jakarta Timur', 'province' => 'DKI Jakarta', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Kepulauan Seribu', 'province' => 'DKI Jakarta', 'created_at' => $now, 'updated_at' => $now],
            
            // Jawa Barat
            ['city' => 'Bandung', 'province' => 'Jawa Barat', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Bekasi', 'province' => 'Jawa Barat', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Bogor', 'province' => 'Jawa Barat', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Cirebon', 'province' => 'Jawa Barat', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Depok', 'province' => 'Jawa Barat', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Sukabumi', 'province' => 'Jawa Barat', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Tasikmalaya', 'province' => 'Jawa Barat', 'created_at' => $now, 'updated_at' => $now],
            
            // Jawa Tengah
            ['city' => 'Semarang', 'province' => 'Jawa Tengah', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Solo', 'province' => 'Jawa Tengah', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Yogyakarta', 'province' => 'DI Yogyakarta', 'created_at' => $now, 'updated_at' => $now],
            
            // Jawa Timur
            ['city' => 'Surabaya', 'province' => 'Jawa Timur', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Malang', 'province' => 'Jawa Timur', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Kediri', 'province' => 'Jawa Timur', 'created_at' => $now, 'updated_at' => $now],
            
            // Banten
            ['city' => 'Tangerang', 'province' => 'Banten', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Tangerang Selatan', 'province' => 'Banten', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Serang', 'province' => 'Banten', 'created_at' => $now, 'updated_at' => $now],
            
            // Sumatera
            ['city' => 'Medan', 'province' => 'Sumatera Utara', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Palembang', 'province' => 'Sumatera Selatan', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Padang', 'province' => 'Sumatera Barat', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Pekanbaru', 'province' => 'Riau', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Bandar Lampung', 'province' => 'Lampung', 'created_at' => $now, 'updated_at' => $now],
            
            // Kalimantan
            ['city' => 'Balikpapan', 'province' => 'Kalimantan Timur', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Samarinda', 'province' => 'Kalimantan Timur', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Pontianak', 'province' => 'Kalimantan Barat', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Banjarmasin', 'province' => 'Kalimantan Selatan', 'created_at' => $now, 'updated_at' => $now],
            
            // Sulawesi
            ['city' => 'Makassar', 'province' => 'Sulawesi Selatan', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Manado', 'province' => 'Sulawesi Utara', 'created_at' => $now, 'updated_at' => $now],
            
            // Bali & Nusa Tenggara
            ['city' => 'Denpasar', 'province' => 'Bali', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Mataram', 'province' => 'Nusa Tenggara Barat', 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('master_kota')->insert($cities);
    }
}