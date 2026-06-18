<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            HtuWeekEventsSeeder::class,
            DetailedJobPostsSeeder::class,
            DemoMentorshipChatSeeder::class,
            DemoAlumniPeerChatSeeder::class,
            DemoMentorshipGroupSeeder::class,
        ]);
    }
}
