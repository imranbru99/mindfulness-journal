<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SatiPage::query()->updateOrCreate(
            ['page_title' => 'Page 1'],
            [
                'page_title' => 'Page 1',
                'noted_on' => '2026-12-02',
                'body_feel' => 'Body 1',
                'mood_word' => 'Mood 1',
                'minutes' => 3,
                'private' => true,
                'words' => 'Notes for words on record 1.'
            ]
        );
        \App\Models\SatiPage::query()->updateOrCreate(
            ['page_title' => 'Page 2'],
            [
                'page_title' => 'Page 2',
                'noted_on' => '2026-12-03',
                'body_feel' => 'Body 2',
                'mood_word' => 'Mood 2',
                'minutes' => 7,
                'private' => false,
                'words' => 'Notes for words on record 2.'
            ]
        );
        \App\Models\SatiPage::query()->updateOrCreate(
            ['page_title' => 'Page 3'],
            [
                'page_title' => 'Page 3',
                'noted_on' => '2026-12-04',
                'body_feel' => 'Body 3',
                'mood_word' => 'Mood 3',
                'minutes' => 11,
                'private' => true,
                'words' => 'Notes for words on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Satijournal Center',
                'reach' => 'desk1@mindfulness-journal.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Satijournal Center',
                'reach' => 'desk2@mindfulness-journal.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Satijournal Center',
                'reach' => 'desk3@mindfulness-journal.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
