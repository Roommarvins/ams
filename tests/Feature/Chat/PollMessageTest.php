<?php

namespace Tests\Feature\Chat;

use App\Models\Message;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesChatFixtures;
use Tests\TestCase;

class PollMessageTest extends TestCase
{
    use CreatesChatFixtures;
    use RefreshDatabase;

    public function test_group_member_can_create_poll_and_vote(): void
    {
        $fixtures = $this->createGroupConversation();
        $mentor = $fixtures['mentor'];
        $student = $fixtures['student'];
        $conversation = $fixtures['conversation'];

        $create = $this->actingAs($mentor)
            ->postJson(route('chat.messages.store', $conversation), [
                'type' => 'poll',
                'poll_question' => 'Preferred stack?',
                'poll_options' => ['Laravel', 'Django'],
            ]);

        $create->assertCreated();
        $messageId = $create->json('message.id');

        $this->actingAs($student)
            ->postJson(route('chat.messages.vote', [$conversation, $messageId]), [
                'option_index' => 1,
            ])
            ->assertOk()
            ->assertJsonPath('message.poll.my_vote', 1)
            ->assertJsonPath('message.poll.vote_counts.1', 1);

        $this->assertDatabaseHas('message_poll_votes', [
            'message_id' => $messageId,
            'user_id' => $student->id,
            'option_index' => 1,
        ]);
    }

    public function test_poll_creation_is_rejected_in_one_to_one_chat(): void
    {
        $fixtures = $this->createMentorshipConversation();

        $this->actingAs($fixtures['student'])
            ->postJson(route('chat.messages.store', $fixtures['conversation']), [
                'type' => 'poll',
                'poll_question' => 'Not allowed',
                'poll_options' => ['A', 'B'],
            ])
            ->assertUnprocessable();
    }
}
