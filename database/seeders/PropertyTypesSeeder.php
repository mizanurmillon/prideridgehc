<?php

namespace Database\Seeders;

use App\Models\PropertyType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PropertyTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $propertyTypes = [
            ['name' => 'Buy Land', 'icon' => 'frontend/property_type/1.png', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Buy Residential Property', 'icon' => 'frontend/property_type/2.png', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Buy Commercial Property', 'icon' => 'frontend/property_type/3.png', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Rent Land', 'icon' => 'frontend/property_type/4.png', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Rent Residential Property', 'icon' => 'frontend/property_type/5.png', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ];

        PropertyType::insert($propertyTypes);
    }
}
