<?php

namespace Tests\Feature\Chat;

use App\Models\Message;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesChatFixtures;
use Tests\TestCase;

class ReplyToMessageTest extends TestCase
{
    use CreatesChatFixtures;
    use RefreshDatabase;

    public function test_user_can_reply_to_message_in_same_conversation(): void
    {
        $fixtures = $this->createMentorshipConversation();
        $student = $fixtures['student'];
        $conversation = $fixtures['conversation'];

        $original = Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => $fixtures['alumni']->id,
            'body' => 'Original message',
            'type' => Message::TYPE_TEXT,
        ]);

        $response = $this->actingAs($student)
            ->postJson(route('chat.messages.store', $conversation), [
                'body' => 'This is a reply',
                'reply_to_id' => $original->id,
            ]);

        $response->assertCreated()
            ->assertJsonPath('message.body', 'This is a reply')
            ->assertJsonPath('message.reply_to.id', $original->id)
            ->assertJsonPath('message.reply_to.body', 'Original message');

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversation->id,
            'reply_to_message_id' => $original->id,
            'body' => 'This is a reply',
        ]);
    }

    public function test_reply_to_id_must_belong_to_same_conversation(): void
    {
        $first = $this->createMentorshipConversation();
        $second = $this->createMentorshipConversation();

        $foreignMessage = Message::create([
            'conversation_id' => $second['conversation']->id,
            'user_id' => $second['alumni']->id,
            'body' => 'Other thread',
            'type' => Message::TYPE_TEXT,
        ]);

        $this->actingAs($first['student'])
            ->postJson(route('chat.messages.store', $first['conversation']), [
                'body' => 'Invalid reply',
                'reply_to_id' => $foreignMessage->id,
            ])
            ->assertUnprocessable();
    }
}
