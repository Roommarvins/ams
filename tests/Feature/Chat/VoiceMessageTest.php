<?php

namespace Tests\Feature\Chat;

use App\Models\Message;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\CreatesChatFixtures;
use Tests\TestCase;

class VoiceMessageTest extends TestCase
{
    use CreatesChatFixtures;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_user_can_upload_voice_note(): void
    {
        $fixtures = $this->createMentorshipConversation();
        $student = $fixtures['student'];
        $conversation = $fixtures['conversation'];

        $file = UploadedFile::fake()->create('note.webm', 50, 'audio/webm');

        $response = $this->actingAs($student)
            ->post(route('chat.messages.store', $conversation), [
                'type' => Message::TYPE_VOICE,
                'attachment' => $file,
                'voice_duration' => 12,
            ], ['Accept' => 'application/json']);

        $response->assertCreated()
            ->assertJsonPath('message.type', Message::TYPE_VOICE);

        $message = Message::first();
        $this->assertSame('voice', $message->type);
        $this->assertSame(12.0, (float) $message->metadata['duration']);
        Storage::disk('public')->assertExists($message->metadata['path']);
    }

    public function test_user_can_upload_voice_note_with_waveform(): void
    {
        $fixtures = $this->createMentorshipConversation();
        $student = $fixtures['student'];
        $conversation = $fixtures['conversation'];

        $file = UploadedFile::fake()->create('note.webm', 50, 'audio/webm');
        $waveform = array_fill(0, 48, 0.5);

        $response = $this->actingAs($student)
            ->post(route('chat.messages.store', $conversation), [
                'type' => Message::TYPE_VOICE,
                'attachment' => $file,
                'voice_duration' => 8,
                'waveform' => json_encode($waveform),
            ], ['Accept' => 'application/json']);

        $response->assertCreated()
            ->assertJsonPath('message.metadata.waveform', $waveform);

        $message = Message::first();
        $this->assertSame($waveform, $message->metadata['waveform']);
    }

    public function test_voice_note_without_waveform_is_allowed(): void
    {
        $fixtures = $this->createMentorshipConversation();
        $student = $fixtures['student'];
        $conversation = $fixtures['conversation'];

        $file = UploadedFile::fake()->create('note.webm', 50, 'audio/webm');

        $response = $this->actingAs($student)
            ->post(route('chat.messages.store', $conversation), [
                'type' => Message::TYPE_VOICE,
                'attachment' => $file,
                'voice_duration' => 5,
            ], ['Accept' => 'application/json']);

        $response->assertCreated();
        $this->assertArrayNotHasKey('waveform', Message::first()->metadata);
    }
}
