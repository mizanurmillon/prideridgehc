<?php

namespace Database\Seeders;

use App\Models\Properties;
use App\Models\PropertyImage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $properties = [
            [
                'property_type_id' => 1,  // Assuming 1 is a valid property type ID
                'sub_property_id' => 1,   // Assuming 1 is a valid sub-property ID
                'title' => 'Modern Family Home',
                'slug' => 'modern-family-home',
                'price' => 500000,
                'bedroom' => 4,
                'bathroom' => 3,
                'area'=> '5000',
                'latitude'=> '40.7128',
                'longitude'=> '-74.0060',
                'building_year' => '2020',
                'acres' => '1.5',
                'cumulative_days' => '150',
                'location' => '123 Maple Street, Springfield',
                'thumbnail' => 'frontend/property/1.jpg',
                'description' => 'A beautiful modern home located in the heart of the city.',
                'progress_status' => 'In Progress',
                'type' => 'buy',
                'progress' => '60',
                'estimated_complete_date' => '2025-06-01 00:00:00',
                'planing_date' => '2023-01-01 00:00:00',
                'construction_start_date' => '2023-06-01 00:00:00',
                'total_investment' => '400000',
                'target_returris' => '15% ROI',
                'current_performance' => '22% YTD',
                'job_creation' => '10',
                'partnerships' => '10',
                'affordable_housing_units' => '0',
                'status' => 'active',
            ],
            [
                'property_type_id' => 2,  // Assuming 2 is another valid property type ID
                'sub_property_id' => 2,
                'title' => 'Luxury Penthouse',
                'slug' => 'luxury-penthouse',
                'price' => 1500000,
                'bedroom' => 5,
                'bathroom' => 4,
                'area'=> '1000',
                'latitude'=> '40.7128',
                'longitude'=> '-74.0060',
                'building_year' => '2019',
                'acres' => '0.8',
                'cumulative_days' => '200',
                'location' => '123 Maple Street, Springfield',
                'thumbnail' => 'frontend/property/2.jpg',
                'description' => 'A beautiful modern home located in the heart of the city.',
                'progress_status' => 'In Progress',
                'type' => 'rent',
                'progress' => '80',
                'estimated_complete_date' => '2025-06-01 00:00:00',
                'planing_date' => '2023-01-01 00:00:00',
                'construction_start_date' => '2023-06-01 00:00:00',
                'total_investment' => '33333333',
                'target_returris' => '17% ROI',
                'current_performance' => '12% YTD',
                'job_creation' => '11',
                'partnerships' => '22',
                'affordable_housing_units' => '4',
                'status' => 'active',
            ],
            [
                'property_type_id' => 2,  // Assuming 2 is another valid property type ID
                'sub_property_id' => 2,
                'title' => 'Luxury Penthouse1',
                'slug' => 'luxury-penthouse1',
                'price' => 1500000,
                'bedroom' => 5,
                'bathroom' => 4,
                'area'=> '500',
                'latitude'=> '40.7128',
                'longitude'=> '-74.0060',
                'building_year' => '2019',
                'acres' => '0.8',
                'cumulative_days' => '200',
                'location' => '123 Maple Street, Springfield',
                'thumbnail' => 'frontend/property/3.jpg',
                'description' => 'A beautiful modern home located in the heart of the city.',
                'progress_status' => 'Pending',
                'type' => 'buy',
                'progress' => '0',
                'estimated_complete_date' => '2025-06-01 00:00:00',
                'planing_date' => '2023-01-01 00:00:00',
                'construction_start_date' => '2023-06-01 00:00:00',
                'total_investment' => '33333333',
                'target_returris' => '17% ROI',
                'current_performance' => '12% YTD',
                'job_creation' => '11',
                'partnerships' => '22',
                'affordable_housing_units' => '4',
                'status' => 'active',
            ],
            [
                'property_type_id' => 2,  // Assuming 2 is another valid property type ID
                'sub_property_id' => 2,
                'title' => 'Luxury Penthouse2',
                'slug' => 'luxury-penthouse2',
                'price' => 1500000,
                'bedroom' => 5,
                'bathroom' => 4,
                'area'=> '300',
                'latitude'=> '40.7128',
                'longitude'=> '-74.0060',
                'building_year' => '2019',
                'acres' => '0.8',
                'cumulative_days' => '200',
                'location' => '123 Maple Street, Springfield',
                'thumbnail' => 'frontend/property/4.jpg',
                'description' => 'A beautiful modern home located in the heart of the city.',
                'progress_status' => 'Complete',
                'type' => 'rent',
                'progress' => '100',
                'estimated_complete_date' => '2025-06-01 00:00:00',
                'planing_date' => '2023-01-01 00:00:00',
                'construction_start_date' => '2023-06-01 00:00:00',
                'total_investment' => '33333333',
                'target_returris' => '17% ROI',
                'current_performance' => '12% YTD',
                'job_creation' => '11',
                'partnerships' => '22',
                'affordable_housing_units' => '4',
                'status' => 'active',
            ],
            [
                'property_type_id' => 2,  // Assuming 2 is another valid property type ID
                'sub_property_id' => 2,
                'title' => 'Luxury Penthouse3',
                'slug' => 'luxury-penthouse3',
                'price' => 1500000,
                'bedroom' => 5,
                'bathroom' => 4,
                'area'=> '400',
                'latitude'=> '40.7128',
                'longitude'=> '-74.0060',
                'building_year' => '2019',
                'acres' => '0.8',
                'cumulative_days' => '200',
                'location' => '123 Maple Street, Springfield',
                'thumbnail' => 'frontend/property/5.jpg',
                'description' => 'A beautiful modern home located in the heart of the city.',
                'progress_status' => 'Cancel',
                'type' => 'buy',
                'progress' => '44',
                'estimated_complete_date' => '2025-06-01 00:00:00',
                'planing_date' => '2023-01-01 00:00:00',
                'construction_start_date' => '2023-06-01 00:00:00',
                'total_investment' => '33333333',
                'target_returris' => '17% ROI',
                'current_performance' => '12% YTD',
                'job_creation' => '11',
                'partnerships' => '22',
                'affordable_housing_units' => '4',
                'status' => 'active',
            ],
        ];

        // Insert the properties data
        foreach ($properties as $propertyData) {
            $property = Properties::create($propertyData);

            // Define the associated images data for each property
            $images = [
                'frontend/property/5.jpg',
                'frontend/property/2.jpg',
                'frontend/property/1.jpg',
            ];

            // Insert the images for the current property
            foreach ($images as $imageUrl) {
                PropertyImage::create([
                    'properties_id' => $property->id,
                    'image_url' => $imageUrl,
                ]);
            }
        }
    }
}
