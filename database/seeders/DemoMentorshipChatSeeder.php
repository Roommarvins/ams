<?php

namespace Database\Seeders;

use App\Models\MentorshipRequest;
use App\Models\Message;
use App\Models\User;
use App\Services\ConversationService;
use Illuminate\Database\Seeder;

class DemoMentorshipChatSeeder extends Seeder
{
    public function run(): void
    {
        $student = User::where('email', '0325060001@htu.edu.gh')->first();
        $alumni = User::where('email', 'alumni@htu.edu.gh')->first();

        if (! $student || ! $alumni) {
            $this->command?->warn('Student or alumni user not found — run DatabaseSeeder first.');

            return;
        }

        $mentorshipRequest = MentorshipRequest::firstOrCreate(
            [
                'student_id' => $student->id,
                'alumni_id' => $alumni->id,
                'field_of_interest' => 'Software Engineering & Career Guidance',
            ],
            [
                'message' => 'I am a Level 300 IT student interested in software development careers. I would appreciate guidance on internships and building my portfolio.',
                'status' => 'accepted',
            ]
        );

        if ($mentorshipRequest->status !== 'accepted') {
            $mentorshipRequest->forceFill(['status' => 'accepted'])->save();
        }

        $conversation = app(ConversationService::class)->createForMentorship($mentorshipRequest);

        if (Message::where('conversation_id', $conversation->id)->exists()) {
            return;
        }

        $messages = [
            ['user_id' => $student->id, 'body' => 'Hello Jane! Thank you for accepting my mentorship request. I am really interested in learning about software engineering careers in Ghana.'],
            ['user_id' => $alumni->id, 'body' => 'Hi John, happy to help! Tell me a bit about your current skills — are you working with any programming languages or frameworks yet?'],
            ['user_id' => $student->id, 'body' => 'I have done some PHP and Laravel in class, plus basic HTML/CSS. I also built a small student attendance tracker for my project work.'],
            ['user_id' => $alumni->id, 'body' => 'That is a solid start. Laravel is widely used here in Accra. I would suggest contributing to one open-source project and preparing a GitHub portfolio before applying for internships.'],
            ['user_id' => $student->id, 'body' => 'That makes sense. Are there any companies or internship programmes you would recommend for HTU IT students?'],
            ['user_id' => $alumni->id, 'body' => 'Check the Opportunities board on AMS — there are fintech and VRA postings. Also look at Ghana Tech Lab and MTN Ghana\'s graduate programmes. Let us schedule a call next week to review your CV.'],
        ];

        foreach ($messages as $index => $message) {
            Message::create([
                'conversation_id' => $conversation->id,
                'user_id' => $message['user_id'],
                'body' => $message['body'],
                'created_at' => now()->subHours(count($messages) - $index),
                'updated_at' => now()->subHours(count($messages) - $index),
            ]);
        }
    }
}
