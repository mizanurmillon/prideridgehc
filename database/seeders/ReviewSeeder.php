<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('reviews')->insert([
            [
                'user_id' => 2,
                'rating' => 5,
                'message' => 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Libero aut, iste blanditiis animi ab illum, distinctio dolor expedita ratione ullam quaerat sequi numquam ad, nostrum delectus placeat quod assumenda ex!',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'rating' => 4,
                'message' => 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Libero aut, iste blanditiis animi ab illum, distinctio dolor expedita ratione ullam quaerat sequi numquam ad, nostrum delectus placeat quod assumenda ex!',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'rating' => 3,
                'message' => 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Libero aut, iste blanditiis animi ab illum, distinctio dolor expedita ratione ullam quaerat sequi numquam ad, nostrum delectus placeat quod assumenda ex!',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'rating' => 2,
                'message' => 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Libero aut, iste blanditiis animi ab illum, distinctio dolor expedita ratione ullam quaerat sequi numquam ad, nostrum delectus placeat quod assumenda ex!',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'rating' => 1,
                'message' => 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Libero aut, iste blanditiis animi ab illum, distinctio dolor expedita ratione ullam quaerat sequi numquam ad, nostrum delectus placeat quod assumenda ex!',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'rating' => 1,
                'message' => 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Libero aut, iste blanditiis animi ab illum, distinctio dolor expedita ratione ullam quaerat sequi numquam ad, nostrum delectus placeat quod assumenda ex!',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'rating' => 1,
                'message' => 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Libero aut, iste blanditiis animi ab illum, distinctio dolor expedita ratione ullam quaerat sequi numquam ad, nostrum delectus placeat quod assumenda ex!',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }


}
