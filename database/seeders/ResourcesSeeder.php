<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResourcesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('resources')->insert([
            [
                'resources_categories_id' => 1,
                'title' => 'Laravel Documentation',
                'url' => 'https://laravel.com/docs',
                'description' => 'Official Laravel documentation.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'resources_categories_id' => 2,
                'title' => 'PHP Documentation',
                'url' => 'https://www.php.net/docs.php',
                'description' => 'Official PHP documentation.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'resources_categories_id' => 3,
                'title' => 'Stack Overflow',
                'url' => 'https://stackoverflow.com',
                'description' => 'Community-driven Q&A for programming.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'resources_categories_id' => 4,
                'title' => 'MDN Web Docs',
                'url' => 'https://developer.mozilla.org',
                'description' => 'Web development documentation.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'resources_categories_id' => 5,
                'title' => 'GitHub',
                'url' => 'https://github.com',
                'description' => 'Code hosting platform.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
