<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CampaignTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $today = date('Y-m-d');
        
        $campaigns = [
            [
                'name' => 'Beauty Product Review Campaign',
                'status' => 'OPEN REGISTRATION',
                'category' => 'Beauty',
                'tipe_project' => 'Instagram Post',
                'platform' => 'Instagram',
                'kuota' => '50',
                'start_reg' => $today,
                'end_reg' => date('Y-m-d', strtotime('+2 weeks')),
                'description' => 'Campaign untuk review produk beauty terbaru dengan engagement yang tinggi',
                'kriteria' => 'Followers minimal 1K, engagement rate minimal 3%, aktif di Instagram',
                'benefit_point' => 1000,
                'benefit_fee' => 500000,
                'sow_campaign' => 'Buat 1 post Instagram dengan review produk, minimal 3 foto, caption engaging',
                'whatsapp_group' => 'https://chat.whatsapp.com/example1',
                'product_knowledge' => 'Akan diberikan setelah registrasi diterima',
                'is_storyline' => 1,
                'submit_draft' => date('Y-m-d', strtotime('+3 weeks')),
                'preview_draft' => date('Y-m-d', strtotime('+4 weeks')),
                'upload_konten' => date('Y-m-d', strtotime('+5 weeks')),
                'bukti_tayang' => date('Y-m-d', strtotime('+6 weeks')),
                'bukti_insight' => date('Y-m-d', strtotime('+7 weeks')),
                'participant' => 0,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Skincare Routine TikTok Challenge',
                'status' => 'OPEN REGISTRATION',
                'category' => 'Skincare',
                'tipe_project' => 'TikTok Video',
                'platform' => 'TikTok',
                'kuota' => '30',
                'start_reg' => $today,
                'end_reg' => date('Y-m-d', strtotime('+3 weeks')),
                'description' => 'Challenge TikTok untuk menampilkan skincare routine harian',
                'kriteria' => 'Followers TikTok minimal 5K, pernah buat konten skincare',
                'benefit_point' => 750,
                'benefit_fee' => 300000,
                'sow_campaign' => 'Buat video TikTok 30-60 detik showing skincare routine',
                'whatsapp_group' => 'https://chat.whatsapp.com/example2',
                'product_knowledge' => 'PDF guide akan dikirim via email',
                'is_storyline' => 0,
                'submit_draft' => date('Y-m-d', strtotime('+4 weeks')),
                'preview_draft' => date('Y-m-d', strtotime('+5 weeks')),
                'upload_konten' => date('Y-m-d', strtotime('+6 weeks')),
                'bukti_tayang' => date('Y-m-d', strtotime('+7 weeks')),
                'bukti_insight' => date('Y-m-d', strtotime('+8 weeks')),
                'participant' => 0,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('campaign')->insert($campaigns);
    }
}