<?php

namespace Tests\Feature\Chat;

use App\Models\Message;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Support\CreatesChatFixtures;
use Tests\TestCase;

class EditMessageTest extends TestCase
{
    use CreatesChatFixtures;
    use RefreshDatabase;

    public function test_sender_can_edit_message_within_window(): void
    {
        $fixtures = $this->createMentorshipConversation();
        $student = $fixtures['student'];
        $conversation = $fixtures['conversation'];

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => $student->id,
            'body' => 'Hello world',
            'type' => Message::TYPE_TEXT,
        ]);

        $this->actingAs($student)
            ->patchJson(route('chat.messages.update', [$conversation, $message]), [
                'body' => 'Hello updated',
            ])
            ->assertOk()
            ->assertJsonPath('message.body', 'Hello updated')
            ->assertJsonPath('message.edited_at', fn ($value) => $value !== null);

        $this->assertDatabaseHas('messages', [
            'id' => $message->id,
            'body' => 'Hello updated',
        ]);
    }

    public function test_edit_is_blocked_after_window_expires(): void
    {
        config(['ams.chat.edit_window_minutes' => 15]);

        $fixtures = $this->createMentorshipConversation();
        $student = $fixtures['student'];
        $conversation = $fixtures['conversation'];

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => $student->id,
            'body' => 'Old text',
            'type' => Message::TYPE_TEXT,
        ]);
        $message->forceFill([
            'created_at' => Carbon::now()->subMinutes(20),
            'updated_at' => Carbon::now()->subMinutes(20),
        ])->save();

        $this->actingAs($student)
            ->patchJson(route('chat.messages.update', [$conversation, $message]), [
                'body' => 'Too late',
            ])
            ->assertForbidden();
    }

    public function test_non_sender_cannot_edit_message(): void
    {
        $fixtures = $this->createMentorshipConversation();
        $conversation = $fixtures['conversation'];

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => $fixtures['student']->id,
            'body' => 'Private',
            'type' => Message::TYPE_TEXT,
        ]);

        $this->actingAs($fixtures['alumni'])
            ->patchJson(route('chat.messages.update', [$conversation, $message]), [
                'body' => 'Hacked',
            ])
            ->assertForbidden();
    }

    public function test_sender_can_soft_delete_message_and_audit_is_recorded(): void
    {
        $fixtures = $this->createMentorshipConversation();
        $student = $fixtures['student'];
        $conversation = $fixtures['conversation'];

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => $student->id,
            'body' => 'Delete me',
            'type' => Message::TYPE_TEXT,
        ]);

        $this->actingAs($student)
            ->deleteJson(route('chat.messages.destroy', [$conversation, $message]))
            ->assertOk()
            ->assertJsonPath('message.is_deleted', true)
            ->assertJsonPath('message.body', 'Message deleted');

        $this->assertSoftDeleted('messages', ['id' => $message->id]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'message.deleted',
            'model_type' => Message::class,
            'model_id' => $message->id,
        ]);
    }
}
