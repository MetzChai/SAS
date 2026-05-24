<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sas.edu'],
            [
                'name' => 'SAS Admin',
                'password' => 'password123',
            ]
        );

        $samples = [
            [
                'title' => 'Intramurals 2026',
                'content' => 'Join us for the annual intramurals starting next week. All students are encouraged to register with their respective departments.',
                'category' => 'Events',
                'publish_date' => now()->toDateString(),
            ],
            [
                'title' => 'Enrollment Period Extended',
                'content' => 'The enrollment period for the second semester has been extended until Friday. Visit the registrar office for assistance.',
                'category' => 'News',
                'publish_date' => now()->subDay()->toDateString(),
            ],
            [
                'title' => 'Exam Week Schedule',
                'content' => 'Final exams begin on Monday. Please check your class bulletin for room assignments and bring your school ID.',
                'category' => 'Reminders',
                'publish_date' => now()->subDays(2)->toDateString(),
            ],
            [
                'title' => 'Science Fair 2026',
                'content' => 'The campus science fair will be held in the main gymnasium. Exhibits open at 8:00 AM for all grade levels.',
                'category' => 'Events',
                'publish_date' => now()->subDays(3)->toDateString(),
            ],
        ];

        foreach ($samples as $sample) {
            Announcement::updateOrCreate(
                ['title' => $sample['title']],
                $sample
            );
        }
    }
}
