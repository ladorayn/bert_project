<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        
        $products = [
            [
                'nama' => 'Voucher Shopee 50K',
                'deskripsi' => 'Voucher belanja Shopee senilai 50.000',
                'satuan' => 'pcs',
                'point' => 5000,
                'stok' => 100,
                'aktif' => 1,
                'community_id' => 0,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Voucher Tokopedia 100K',
                'deskripsi' => 'Voucher belanja Tokopedia senilai 100.000',
                'satuan' => 'pcs',
                'point' => 10000,
                'stok' => 50,
                'aktif' => 1,
                'community_id' => 0,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Skincare Set Premium',
                'deskripsi' => 'Set skincare premium untuk perawatan wajah',
                'satuan' => 'set',
                'point' => 15000,
                'stok' => 25,
                'aktif' => 1,
                'community_id' => 1,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Makeup Kit Basic',
                'deskripsi' => 'Kit makeup dasar untuk pemula',
                'satuan' => 'set',
                'point' => 8000,
                'stok' => 30,
                'aktif' => 1,
                'community_id' => 1,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Pulsa 25K',
                'deskripsi' => 'Pulsa telepon senilai 25.000',
                'satuan' => 'pcs',
                'point' => 2500,
                'stok' => 200,
                'aktif' => 1,
                'community_id' => 0,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('produk')->insert($products);
    }
}