<?php

namespace Tests\Feature\Chat;

use App\Models\Message;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesChatFixtures;
use Tests\TestCase;

class ReactionTest extends TestCase
{
    use CreatesChatFixtures;
    use RefreshDatabase;

    public function test_user_can_toggle_reaction_on_message(): void
    {
        $fixtures = $this->createMentorshipConversation();
        $student = $fixtures['student'];
        $conversation = $fixtures['conversation'];

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => $fixtures['alumni']->id,
            'body' => 'Great question',
            'type' => Message::TYPE_TEXT,
        ]);

        $this->actingAs($student)
            ->postJson(route('chat.messages.reactions', [$conversation, $message]), [
                'emoji' => '👍',
            ])
            ->assertOk()
            ->assertJsonPath('message.reactions.0.emoji', '👍')
            ->assertJsonPath('message.reactions.0.count', 1)
            ->assertJsonPath('message.reactions.0.reacted_by_me', true);

        $this->actingAs($student)
            ->postJson(route('chat.messages.reactions', [$conversation, $message]), [
                'emoji' => '👍',
            ])
            ->assertOk()
            ->assertJsonPath('message.reactions', []);
    }

    public function test_poll_index_includes_reactions(): void
    {
        $fixtures = $this->createMentorshipConversation();
        $student = $fixtures['student'];
        $conversation = $fixtures['conversation'];

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => $fixtures['alumni']->id,
            'body' => 'Ping',
            'type' => Message::TYPE_TEXT,
        ]);

        $this->actingAs($student)
            ->postJson(route('chat.messages.reactions', [$conversation, $message]), ['emoji' => '👍']);

        $this->actingAs($student)
            ->getJson(route('chat.messages.index', $conversation).'?after_id=0')
            ->assertOk()
            ->assertJsonPath('messages.0.reactions.0.emoji', '👍');
    }
}
