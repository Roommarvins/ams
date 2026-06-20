<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\MentorshipRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_conversations_index_redirects_to_chat_hub(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get(route('conversations.index'))
            ->assertRedirect(route('chat.index'));
    }

    public function test_conversations_show_redirects_to_chat_show(): void
    {
        $student = User::factory()->student()->create();
        $alumni = User::factory()->alumni()->approved()->create();

        $request = MentorshipRequest::create([
            'student_id' => $student->id,
            'alumni_id' => $alumni->id,
            'field_of_interest' => 'Tech',
            'message' => 'Hello,Hello',
            'status' => 'accepted',
        ]);

        $conversation = Conversation::create([
            'type' => Conversation::TYPE_MENTORSHIP,
            'mentorship_request_id' => $request->id,
        ]);

        $this->actingAs($student)
            ->get(route('conversations.show', $conversation))
            ->assertRedirect(route('chat.show', $conversation));
    }

    public function test_student_mentorship_groups_index_redirects_to_chat_with_group_filter(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get(route('student.mentorship-groups.index'))
            ->assertRedirect(route('chat.index', ['filter' => 'mentorship_group']));
    }

    public function test_student_can_load_chat_hub(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get(route('chat.index'))
            ->assertOk()
            ->assertSee('Chat', false)
            ->assertSee('chat-hub', false);
    }
}
