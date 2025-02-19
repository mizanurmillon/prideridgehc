<?php

namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('teams')->insert([
            [
                'name' => 'John Doe',
                'designation' => 'Team Leader',
                'phone' => '1234567890',
                'email' => 'john.doe@example.com',
                'photo' => 'backend/images/d3edcb8713915b67d97d47a4d654758d.png',
                'description' => 'An experienced team leader.',
                'facebook' => 'https://facebook.com/johndoe',
                'twitter' => 'https://twitter.com/johndoe',
                'instagram' => 'https://instagram.com/johndoe',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Jane Smith',
                'designation' => 'Project Manager',
                'phone' => '0987654321',
                'email' => 'jane.smith@example.com',
                'photo' => 'backend/images/a612a336c49cfaaf631848f7bdf79e33.png',
                'description' => 'Expert in project management.',
                'facebook' => 'https://facebook.com/janesmith',
                'twitter' => 'https://twitter.com/janesmith',
                'instagram' => 'https://instagram.com/janesmith',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Jane Smith',
                'designation' => 'Project Manager',
                'phone' => '0987654321',
                'email' => 'jane.smith@example.com',
                'photo' => 'backend/images/a74266716193ff1eb9a29f0e6ba4421d.png',
                'description' => 'Expert in project management.',
                'facebook' => 'https://facebook.com/janesmith',
                'twitter' => 'https://twitter.com/janesmith',
                'instagram' => 'https://instagram.com/janesmith',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
