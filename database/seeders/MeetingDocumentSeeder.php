<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MeetingDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('meeting_documents')->insert([
            [
                'meeting_id' => 1, // Assuming Meeting ID 1 exists
                'document_name' => 'Agenda Document',
                'document_url' => 'https://example.com/documents/agenda1.pdf',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'meeting_id' => 1,
                'document_name' => 'Presentation Slides',
                'document_url' => 'https://example.com/documents/presentation1.pdf',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'meeting_id' => 2, // Assuming Meeting ID 2 exists
                'document_name' => 'Project Overview',
                'document_url' => 'https://example.com/documents/project_overview.pdf',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'meeting_id' => 3, // Assuming Meeting ID 3 exists
                'document_name' => 'Meeting Notes',
                'document_url' => 'https://example.com/documents/meeting_notes.pdf',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
