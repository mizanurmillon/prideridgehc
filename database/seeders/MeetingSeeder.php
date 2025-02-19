<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MeetingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('meetings')->insert([
            [
                'title' => 'Team Meeting',
                'start_time' => Carbon::now()->format('Y-m-d H:i A'),
                'description' => 'Discuss project updates and deadlines.',
                'meeting_link' => 'https://example.com/meeting1',
                'status' => 'pending',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Client Presentation',
                'start_time' => Carbon::now()->format('Y-m-d H:i A'),
                'description' => 'Present the project prototype to the client.',
                'meeting_link' => 'https://example.com/meeting2',
                'status' => 'pending',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Project Kickoff',
                'start_time' => Carbon::now()->format('Y-m-d H:i A'),
                'description' => 'Kickoff meeting for the new project.',
                'meeting_link' => 'https://example.com/meeting3',
                'status' => 'pending',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Weekly Sync-up',
                'start_time' => Carbon::now()->format('Y-m-d H:i A'),
                'description' => 'Weekly team sync-up to discuss progress.',
                'meeting_link' => 'https://example.com/meeting4',
                'status' => 'pending',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
