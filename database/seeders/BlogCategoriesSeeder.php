<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Technology', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Health', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Travel', 'status' => 'inactive', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Education', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ];

        BlogCategory::insert($categories);
    }
}
