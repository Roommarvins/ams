<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class HtuWeekEventsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@htu.edu.gh')->first();

        if (! $admin) {
            $this->command?->warn('Admin user not found — run DatabaseSeeder first.');

            return;
        }

        $events = [
            [
                'title' => 'HTU Halls Week Opening Ceremony',
                'description' => 'Kick off Halls Week with a grand opening ceremony featuring hall anthems, cultural displays, and addresses from hall leadership and university officials.',
                'venue' => 'Main Auditorium',
                'event_date' => now()->addDays(14)->setTime(10, 0),
                'capacity' => 800,
            ],
            [
                'title' => 'Inter-Hall Sports Gala',
                'description' => 'Compete or cheer as halls battle it out in football, athletics, volleyball, and table tennis. Medals and bragging rights on the line.',
                'venue' => 'Sports Complex',
                'event_date' => now()->addDays(15)->setTime(8, 0),
                'capacity' => 300,
            ],
            [
                'title' => 'Halls Week Cultural Night',
                'description' => 'An evening of music, dance, drama, and fashion showcasing the rich cultural diversity of HTU hall residents.',
                'venue' => 'Amphitheatre',
                'event_date' => now()->addDays(16)->setTime(18, 0),
                'capacity' => 400,
            ],
            [
                'title' => 'Hall Leaders Forum & Networking',
                'description' => 'Hall executives and aspiring leaders connect with alumni mentors, discuss governance, and share best practices for student leadership.',
                'venue' => 'Student Centre',
                'event_date' => now()->addDays(17)->setTime(14, 0),
                'capacity' => 150,
            ],
            [
                'title' => 'Faculty of Engineering Open Day',
                'description' => 'Tour engineering workshops, meet faculty, and explore student projects in mechanical, electrical, and civil engineering.',
                'venue' => 'Engineering Block',
                'event_date' => now()->addDays(21)->setTime(9, 0),
                'capacity' => 200,
            ],
            [
                'title' => 'Faculty of Applied Sciences Exhibition',
                'description' => 'Student-led science fair featuring lab demonstrations, research posters, and innovations from applied sciences programmes.',
                'venue' => 'Applied Sciences Lab',
                'event_date' => now()->addDays(22)->setTime(10, 0),
                'capacity' => 120,
            ],
            [
                'title' => 'Faculty of Business & Management Career Fair',
                'description' => 'Meet recruiters from banks, FMCG firms, and startups. Bring your CV and dress for success.',
                'venue' => 'Business School Hall',
                'event_date' => now()->addDays(23)->setTime(9, 30),
                'capacity' => 250,
            ],
            [
                'title' => 'Department of IT Hackathon Showcase',
                'description' => 'Final-year IT students present hackathon solutions in web development, mobile apps, and data analytics.',
                'venue' => 'Computer Lab Block',
                'event_date' => now()->addDays(24)->setTime(13, 0),
                'capacity' => 80,
            ],
            [
                'title' => 'Inter-Faculty Debate Championship',
                'description' => 'Faculties face off in a parliamentary-style debate on technology, governance, and Ghana\'s future workforce.',
                'venue' => 'Lecture Theatre A',
                'event_date' => now()->addDays(25)->setTime(15, 0),
                'capacity' => 100,
            ],
        ];

        foreach ($events as $event) {
            Event::firstOrCreate(
                ['title' => $event['title']],
                array_merge($event, ['created_by' => $admin->id])
            );
        }
    }
}
