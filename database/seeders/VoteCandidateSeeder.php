<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VoteCandidateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('vote_candidates')->insert([
            [
                'voting_id' => 1,
                'name' => 'John Doe',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'voting_id' => 1,
                'name' => 'Jane Smith',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'voting_id' => 2,
                'name' => 'Alice Johnson',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'voting_id' => 2,
                'name' => 'Bob Brown',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'voting_id' => 3,
                'name' => 'Charlie Green',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
