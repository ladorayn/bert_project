<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DaerahProvinsiTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        
        $provinces = [
            ['kode' => 11, 'nama' => 'ACEH', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 12, 'nama' => 'SUMATERA UTARA', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 13, 'nama' => 'SUMATERA BARAT', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 14, 'nama' => 'RIAU', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 15, 'nama' => 'JAMBI', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 16, 'nama' => 'SUMATERA SELATAN', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 17, 'nama' => 'BENGKULU', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 18, 'nama' => 'LAMPUNG', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 19, 'nama' => 'KEPULAUAN BANGKA BELITUNG', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 21, 'nama' => 'KEPULAUAN RIAU', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 31, 'nama' => 'DKI JAKARTA', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 32, 'nama' => 'JAWA BARAT', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 33, 'nama' => 'JAWA TENGAH', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 34, 'nama' => 'DI YOGYAKARTA', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 35, 'nama' => 'JAWA TIMUR', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 36, 'nama' => 'BANTEN', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 51, 'nama' => 'BALI', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 52, 'nama' => 'NUSA TENGGARA BARAT', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 53, 'nama' => 'NUSA TENGGARA TIMUR', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 61, 'nama' => 'KALIMANTAN BARAT', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 62, 'nama' => 'KALIMANTAN TENGAH', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 63, 'nama' => 'KALIMANTAN SELATAN', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 64, 'nama' => 'KALIMANTAN TIMUR', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 65, 'nama' => 'KALIMANTAN UTARA', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 71, 'nama' => 'SULAWESI UTARA', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 72, 'nama' => 'SULAWESI TENGAH', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 73, 'nama' => 'SULAWESI SELATAN', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 74, 'nama' => 'SULAWESI TENGGARA', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 75, 'nama' => 'GORONTALO', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 76, 'nama' => 'SULAWESI BARAT', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 81, 'nama' => 'MALUKU', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 82, 'nama' => 'MALUKU UTARA', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 91, 'nama' => 'PAPUA BARAT', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 94, 'nama' => 'PAPUA', 'bawah' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('daerah_provinsi')->insert($provinces);
    }
}