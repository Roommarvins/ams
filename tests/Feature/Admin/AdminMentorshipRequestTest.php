<?php

namespace Tests\Feature\Admin;

use App\Models\Conversation;
use App\Models\MentorshipRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMentorshipRequestTest extends TestCase
{
    use RefreshDatabase;

    private function createMentorshipRequest(string $status = 'pending'): MentorshipRequest
    {
        $student = User::factory()->student()->create();
        $alumni = User::factory()->alumni()->approved()->create();

        return MentorshipRequest::create([
            'student_id' => $student->id,
            'alumni_id' => $alumni->id,
            'field_of_interest' => 'Software Engineering',
            'message' => 'I would like guidance on my career path.',
            'status' => $status,
        ]);
    }

    public function test_admin_can_view_mentorship_requests_index(): void
    {
        $admin = User::factory()->admin()->create();
        $request = $this->createMentorshipRequest();

        $this->actingAs($admin)
            ->get(route('admin.mentorship.index'))
            ->assertOk()
            ->assertSee($request->student->name)
            ->assertSee('Delete');
    }

    public function test_admin_can_delete_mentorship_request(): void
    {
        $admin = User::factory()->admin()->create();
        $request = $this->createMentorshipRequest();

        $this->actingAs($admin)
            ->delete(route('admin.mentorship.destroy', $request))
            ->assertRedirect(route('admin.mentorship.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('mentorship_requests', ['id' => $request->id]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'mentorship.deleted',
            'model_type' => MentorshipRequest::class,
            'model_id' => $request->id,
            'user_id' => $admin->id,
        ]);
    }

    public function test_admin_delete_cascades_to_conversation_and_messages(): void
    {
        $admin = User::factory()->admin()->create();
        $request = $this->createMentorshipRequest('accepted');

        $conversation = Conversation::create([
            'type' => Conversation::TYPE_MENTORSHIP,
            'mentorship_request_id' => $request->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.mentorship.destroy', $request))
            ->assertRedirect(route('admin.mentorship.index'));

        $this->assertDatabaseMissing('mentorship_requests', ['id' => $request->id]);
        $this->assertDatabaseMissing('conversations', ['id' => $conversation->id]);
    }

    public function test_non_admin_cannot_delete_mentorship_request(): void
    {
        $alumni = User::factory()->alumni()->approved()->create();
        $request = $this->createMentorshipRequest();

        $this->actingAs($alumni)
            ->delete(route('admin.mentorship.destroy', $request))
            ->assertForbidden();

        $this->assertDatabaseHas('mentorship_requests', ['id' => $request->id]);
    }

    public function test_guest_cannot_delete_mentorship_request(): void
    {
        $request = $this->createMentorshipRequest();

        $this->delete(route('admin.mentorship.destroy', $request))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('mentorship_requests', ['id' => $request->id]);
    }
}
