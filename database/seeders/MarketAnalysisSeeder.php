<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarketAnalysisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('market_analyses')->insert([
            [
                'month' => 'January',
                'average_property_value' => '500000',
                'profit' => '20000',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'month' => 'February',
                'average_property_value' => '520000',
                'profit' => '22000',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'month' => 'March',
                'average_property_value' => '530000',
                'profit' => '25000',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
