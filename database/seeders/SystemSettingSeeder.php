<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        SystemSetting::insert([
            [
                'id'             => 1,
                'logo'          => null,
                'favicon'          => null,
                'email'    => 'Hello@synergyinvestmentgroup.com',
                'number' => '5312224555',
                'address'           => '1408 Fort Crook Rd. S., Bellevue, Suite 101, Bellevue, NE 68005',
                'copyright_text'        => '@ All rights reserved. synergy Investment Group',
                'description'    => 'Synergy Investment Group Dedicated to revolutionizing the real estate experience. through innovation and excellance.',
                'created_at'     => Carbon::now(),
                'updated_at'     => Carbon::now(),
            ],
        ]);
    }
}
