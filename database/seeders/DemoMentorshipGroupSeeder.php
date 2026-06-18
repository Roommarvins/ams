<?php

namespace Database\Seeders;

use App\Models\MentorshipGroup;
use App\Models\Message;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\MentorshipGroupService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoMentorshipGroupSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@htu.edu.gh')->first();
        $mentor = User::where('email', 'alumni@htu.edu.gh')->first();
        $studentOne = User::where('email', '0325060001@htu.edu.gh')->first();

        if (! $admin || ! $mentor || ! $studentOne) {
            $this->command?->warn('Admin, Jane alumni, or student user not found — run DatabaseSeeder first.');

            return;
        }

        $studentTwo = User::firstOrCreate(
            ['email' => '0325060002@htu.edu.gh'],
            ['name' => 'Ama Boateng', 'password' => Hash::make('password')]
        );
        $studentTwo->forceFill([
            'role' => 'student',
            'status' => 'approved',
            'email_verified_at' => now(),
            'htu_index_number' => '0325060002',
        ])->save();
        StudentProfile::updateOrCreate(
            ['user_id' => $studentTwo->id],
            ['department' => 'Information Technology', 'program' => 'BSc IT', 'level' => '200']
        );

        $studentThree = User::firstOrCreate(
            ['email' => '0325060003@htu.edu.gh'],
            ['name' => 'Kojo Adom', 'password' => Hash::make('password')]
        );
        $studentThree->forceFill([
            'role' => 'student',
            'status' => 'approved',
            'email_verified_at' => now(),
            'htu_index_number' => '0325060003',
        ])->save();
        StudentProfile::updateOrCreate(
            ['user_id' => $studentThree->id],
            ['department' => 'Computer Science', 'program' => 'BSc CS', 'level' => '300']
        );

        $service = app(MentorshipGroupService::class);

        $group = MentorshipGroup::firstOrCreate(
            ['title' => 'Software Engineering Cohort — Spring 2026'],
            [
                'description' => 'A guided group mentorship programme for IT and CS students exploring software careers in Ghana.',
                'field_of_interest' => 'Software Engineering',
                'status' => MentorshipGroup::STATUS_ACTIVE,
                'max_students' => 10,
                'created_by' => $admin->id,
                'alumni_id' => $mentor->id,
                'admin_notes' => 'Demo group for HTU AMS roadmap testing.',
            ]
        );

        if ($group->wasRecentlyCreated || $group->members()->count() === 0) {
            $service->addStudents($group, [$studentOne->id, $studentTwo->id, $studentThree->id]);
        }

        if ($group->status !== MentorshipGroup::STATUS_ACTIVE) {
            $group->forceFill(['status' => MentorshipGroup::STATUS_ACTIVE, 'alumni_id' => $mentor->id])->save();
        }

        $conversation = $service->createGroupConversation($group->fresh());

        if (Message::where('conversation_id', $conversation->id)->exists()) {
            return;
        }

        $messages = [
            ['user_id' => $mentor->id, 'body' => 'Welcome everyone! I am Jane, your group mentor. Let us use this space to share goals, questions, and progress on software engineering careers.'],
            ['user_id' => $studentOne->id, 'body' => 'Thank you Jane! I am John, Level 300 IT. I am especially interested in Laravel and backend development roles in Accra.'],
            ['user_id' => $studentTwo->id, 'body' => 'Hi all — Ama here. I am still exploring whether to focus on mobile or web development. Glad to be in this cohort.'],
            ['user_id' => $studentThree->id, 'body' => 'Kojo checking in. I have done some internship applications already and would appreciate feedback on my CV.'],
            ['user_id' => $mentor->id, 'body' => 'Great introductions. This week, please share one project on your GitHub or portfolio. Next session we will discuss internship timelines and HTU Opportunities board postings.'],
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
