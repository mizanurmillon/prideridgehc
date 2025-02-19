<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CommunicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('communications')->insert([
            [
                'title' => 'Annual General Meeting',
                'slug' => Str::slug('Annual General Meeting'),
                'date' => 'November 20, 2024',
                'start_time' => '7:00 AM',
                'end_time' => '7:00 PM',
                'location' => 'Dhaka, Bangladesh',
                'description' => 'Annual meeting for all stakeholders.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Project Kickoff',
                'slug' => Str::slug('Project Kickoff'),
                'date' => 'November 21, 2024',
                'start_time' => '9:00 AM',
                'end_time' => '5:00 PM',
                'location' => 'Chittagong, Bangladesh',
                'description' => 'Kickoff meeting for new project.',
                'status' => 'inactive',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Team Building Workshop',
                'slug' => Str::slug('Team Building Workshop'),
                'date' => 'November 22, 2024',
                'start_time' => '10:00 AM',
                'end_time' => '4:00 PM',
                'location' => 'Sylhet, Bangladesh',
                'description' => 'Workshop to strengthen team collaboration.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Financial Review',
                'slug' => Str::slug('Financial Review'),
                'date' => 'November 23, 2024',
                'start_time' => '8:00 AM',
                'end_time' => '12:00 PM',
                'location' => 'Barisal, Bangladesh',
                'description' => 'Quarterly financial review meeting.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Product Launch Event',
                'slug' => Str::slug('Product Launch Event'),
                'date' => 'November 24, 2024',
                'start_time' => '6:00 PM',
                'end_time' => '10:00 PM',
                'location' => 'Khulna, Bangladesh',
                'description' => 'Launching our new product line.',
                'status' => 'inactive',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
