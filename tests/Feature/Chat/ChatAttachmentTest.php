<?php

namespace Tests\Feature\Chat;

use App\Models\Message;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\CreatesChatFixtures;
use Tests\TestCase;

class ChatAttachmentTest extends TestCase
{
    use CreatesChatFixtures;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_user_can_upload_image_attachment(): void
    {
        $fixtures = $this->createMentorshipConversation();
        $student = $fixtures['student'];
        $conversation = $fixtures['conversation'];

        $file = UploadedFile::fake()->create('photo.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($student)
            ->post(route('chat.messages.store', $conversation), [
                'type' => Message::TYPE_IMAGE,
                'attachment' => $file,
            ], ['Accept' => 'application/json']);

        $response->assertCreated()
            ->assertJsonPath('message.type', Message::TYPE_IMAGE);

        $message = Message::first();
        $this->assertNotNull($message?->metadata['path'] ?? null);
        Storage::disk('public')->assertExists($message->metadata['path']);
    }

    public function test_invalid_mime_is_rejected(): void
    {
        $fixtures = $this->createMentorshipConversation();
        $student = $fixtures['student'];
        $conversation = $fixtures['conversation'];

        $file = UploadedFile::fake()->create('script.exe', 100, 'application/x-msdownload');

        $this->actingAs($student)
            ->post(route('chat.messages.store', $conversation), [
                'type' => Message::TYPE_FILE,
                'attachment' => $file,
            ], ['Accept' => 'application/json'])
            ->assertUnprocessable();
    }
}
