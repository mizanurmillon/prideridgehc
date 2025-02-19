<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VotingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('votings')->insert([
            [
                'title' => 'Annual General Meeting',
                'start_date' => Carbon::now()->format('Y-m-d H:i A'),
                'end_date' => Carbon::now()->addDays(7)->format('Y-m-d H:i A'),
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Election for Board Members',
                'start_date' => Carbon::now()->subDays(10)->format('Y-m-d H:i A'),
                'end_date' => Carbon::now()->subDays(3)->format('Y-m-d H:i A'),
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Quarterly Financial Review',
                'start_date' => Carbon::now()->addDays(1)->format('Y-m-d H:i A'),
                'end_date' => Carbon::now()->addDays(8)->format('Y-m-d H:i A'),
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Employee Satisfaction Survey',
                'start_date' => Carbon::now()->subDays(15)->format('Y-m-d H:i A'),
                'end_date' => Carbon::now()->subDays(10)->format('Y-m-d H:i A'),
                'status' => 'inactive',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Community Outreach Program',
                'start_date' => Carbon::now()->addDays(5)->format('Y-m-d H:i A'),
                'end_date' => Carbon::now()->addDays(12)->format('Y-m-d H:i A'),
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
