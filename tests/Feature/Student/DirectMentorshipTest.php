<?php

namespace Tests\Feature\Student;

use App\Models\AlumniProfile;
use App\Models\MentorshipRequest;
use App\Models\User;
use App\Notifications\MentorshipRequestReceived;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class DirectMentorshipTest extends TestCase
{
    use RefreshDatabase;

    private function approvedAlumni(): User
    {
        $alumni = User::factory()->alumni()->approved()->create();
        AlumniProfile::create([
            'user_id' => $alumni->id,
            'department' => 'Information Technology',
            'programme' => 'BSc IT',
        ]);

        return $alumni;
    }

    public function test_student_can_request_mentorship_from_specific_alumni(): void
    {
        Notification::fake();

        $student = User::factory()->student()->create();
        $alumni = $this->approvedAlumni();

        $response = $this->actingAs($student)->post(route('student.mentorship.store'), [
            'alumni_id' => $alumni->id,
            'field_of_interest' => 'Software Engineering',
            'message' => 'I would like guidance on internships.',
        ]);

        $response->assertRedirect(route('student.mentorship.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('mentorship_requests', [
            'student_id' => $student->id,
            'alumni_id' => $alumni->id,
            'status' => 'pending',
            'field_of_interest' => 'Software Engineering',
        ]);

        Notification::assertSentTo($alumni, MentorshipRequestReceived::class);
    }

    public function test_student_cannot_submit_duplicate_pending_request_to_same_alumni(): void
    {
        $student = User::factory()->student()->create();
        $alumni = $this->approvedAlumni();

        MentorshipRequest::create([
            'student_id' => $student->id,
            'alumni_id' => $alumni->id,
            'field_of_interest' => 'Networking',
            'message' => 'Existing request',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($student)->from(route('student.mentorship.index'))->post(route('student.mentorship.store'), [
            'alumni_id' => $alumni->id,
            'field_of_interest' => 'Networking',
            'message' => 'Another request',
        ]);

        $response->assertRedirect(route('student.mentorship.index'));
        $response->assertSessionHasErrors('alumni_id');
        $this->assertEquals(1, MentorshipRequest::where('student_id', $student->id)->where('alumni_id', $alumni->id)->count());
    }

    public function test_student_cannot_exceed_pending_request_cap(): void
    {
        $student = User::factory()->student()->create();
        $alumni = $this->approvedAlumni();

        for ($i = 0; $i < 5; $i++) {
            MentorshipRequest::create([
                'student_id' => $student->id,
                'alumni_id' => User::factory()->alumni()->approved()->create()->id,
                'field_of_interest' => "Field {$i}",
                'message' => 'Pending',
                'status' => 'pending',
            ]);
        }

        $response = $this->actingAs($student)->from(route('student.mentorship.index'))->post(route('student.mentorship.store'), [
            'alumni_id' => $alumni->id,
            'field_of_interest' => 'Sixth',
            'message' => 'Too many',
        ]);

        $response->assertRedirect(route('student.mentorship.index'));
        $response->assertSessionHasErrors('alumni_id');
    }

    public function test_alumni_id_must_be_approved_alumni(): void
    {
        $student = User::factory()->student()->create();
        $pendingAlumni = User::factory()->alumni()->pending()->create();

        $response = $this->actingAs($student)->post(route('student.mentorship.store'), [
            'alumni_id' => $pendingAlumni->id,
            'field_of_interest' => 'Test',
            'message' => 'Test message',
        ]);

        $response->assertSessionHasErrors('alumni_id');
    }
}
