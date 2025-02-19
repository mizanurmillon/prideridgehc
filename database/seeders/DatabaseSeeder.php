<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UsersTableSeeder::class);
        $this->call(SocialMediaSeeder::class);
        $this->call(SystemSettingSeeder::class);
        $this->call(DynamicPageSeeder::class);
        $this->call(FaqSeeder::class);
        $this->call(BlogCategoriesSeeder::class);
        $this->call(BlogsSeeder::class);
        $this->call(PropertyTypesSeeder::class);
        $this->call(CMSSeeder::class);
        $this->call(TeamSeeder::class);
        $this->call(ListOfficerSeeder::class);
        $this->call(SubPropertySeeder::class);
        $this->call(ServiceSeeder::class);
        $this->call(OpenJobSeeder::class);
        $this->call(ReviewSeeder::class);
        $this->call(PropertySeeder::class);
        $this->call(MeetingSeeder::class);
        $this->call(MeetingDocumentSeeder::class);
        $this->call(VotingSeeder::class);
        $this->call(VoteCandidateSeeder::class);
        $this->call(CommunicationSeeder::class);
        $this->call(ResourcesCategoriesSeeder::class);
        $this->call(ResourcesSeeder::class);
        $this->call(MarketAnalysisSeeder::class);
    }
}
