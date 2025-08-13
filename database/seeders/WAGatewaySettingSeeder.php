<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WAGatewaySettingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('w_a_gateway_settings')->insert([
            'api_url' => 'https://api.whatsapp.com/send',
            'api_key' => 'API_KEY_ANDA',
            'sender_number' => '6281234567890',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
