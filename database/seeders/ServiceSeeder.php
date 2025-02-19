<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('services')->insert([
            [
                'title' => 'Web Development',
                'slug' => 'web-development',
                'image' => '/backend/images/8bf93818a6930ad6b02773fb86238a81.jpg',
                'short_description' => 'Building modern and responsive websites.',
                'description' => 'We offer professional web development services tailored to your business needs.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Graphic Design',
                'slug' => 'graphic-design',
                'image' => '/backend/images/8bf93818a6930ad6b02773fb86238a81.jpg',
                'short_description' => 'Creative graphic design solutions.',
                'description' => 'Our graphic design services bring your ideas to life with stunning visuals.',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
