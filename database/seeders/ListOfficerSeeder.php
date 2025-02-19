<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ListOfficerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('officers')->insert([
            [
                'name' => 'John Doe',
                'designation' => 'Manager',
                'phone' => '1234567890',
                'email' => 'john.doe@example.com',
                'photo' => 'backend/images/a612a336c49cfaaf631848f7bdf79e33.png',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Jane Smith',
                'designation' => 'Assistant Manager',
                'phone' => '0987654321',
                'email' => 'jane.smith@example.com',
                'photo' => 'backend/images/a74266716193ff1eb9a29f0e6ba4421d.png',
                'status' => 'inactive',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Md Mizanur Rahman',
                'designation' => 'Assistant Manager',
                'phone' => '0987654321',
                'email' => 'jane.smith@example.com',
                'photo' => 'backend/images/d3edcb8713915b67d97d47a4d654758d.png',
                'status' => 'inactive',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

    }
}
