<?php

namespace Tests\Support;

use App\Models\Conversation;
use App\Models\ConversationParticipant;
use App\Models\MentorshipGroup;
use App\Models\MentorshipGroupMember;
use App\Models\MentorshipRequest;
use App\Models\User;
use App\Services\ConversationService;
use App\Services\MentorshipGroupService;

trait CreatesChatFixtures
{
    protected function createMentorshipConversation(): array
    {
        $student = User::factory()->student()->create();
        $alumni = User::factory()->alumni()->approved()->create();

        $request = MentorshipRequest::create([
            'student_id' => $student->id,
            'alumni_id' => $alumni->id,
            'field_of_interest' => 'Software Engineering',
            'message' => 'Need mentorship guidance.',
            'status' => 'accepted',
        ]);

        $conversation = app(ConversationService::class)->createForMentorship($request);

        return compact('student', 'alumni', 'request', 'conversation');
    }

    protected function createGroupConversation(): array
    {
        $admin = User::factory()->admin()->create();
        $mentor = User::factory()->alumni()->approved()->create();
        $student = User::factory()->student()->create();

        $group = MentorshipGroup::create([
            'title' => 'Test Group',
            'description' => 'Group chat test',
            'field_of_interest' => 'Tech',
            'alumni_id' => $mentor->id,
            'status' => MentorshipGroup::STATUS_ACTIVE,
            'max_students' => 10,
            'created_by' => $admin->id,
        ]);

        MentorshipGroupMember::create([
            'mentorship_group_id' => $group->id,
            'user_id' => $student->id,
            'role' => 'student',
            'joined_at' => now(),
        ]);

        $conversation = app(MentorshipGroupService::class)->createGroupConversation($group);

        return compact('admin', 'mentor', 'student', 'group', 'conversation');
    }

    protected function createPeerConversation(): array
    {
        $alumniA = User::factory()->alumni()->approved()->create();
        $alumniB = User::factory()->alumni()->approved()->create();

        $conversation = app(ConversationService::class)->findOrCreateAlumniPeerConversation($alumniA, $alumniB);

        return compact('alumniA', 'alumniB', 'conversation');
    }
}
