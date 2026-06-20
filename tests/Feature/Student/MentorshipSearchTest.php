<?php

namespace Tests\Feature\Student;

use App\Models\AlumniProfile;
use App\Models\MentorshipRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MentorshipSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_search_alumni_mentors(): void
    {
        $student = User::factory()->student()->create();
        $alumni = User::factory()->alumni()->approved()->create(['name' => 'Searchable Mentor']);
        $alumni->refresh();
        AlumniProfile::query()->where('user_id', $alumni->id)->update([
            'company' => 'FinTech Ghana',
            'job_title' => 'Engineering Lead',
            'department' => 'Information Technology',
            'industry' => 'Technology',
        ]);

        $this->actingAs($student)
            ->getJson(route('student.mentorship.alumni.search', ['q' => 'FinTech']))
            ->assertOk()
            ->assertJsonFragment(['name' => 'Searchable Mentor'])
            ->assertJsonFragment(['company' => 'FinTech Ghana']);
    }

    public function test_non_student_cannot_access_mentor_search(): void
    {
        $alumni = User::factory()->alumni()->approved()->create();

        $this->actingAs($alumni)
            ->getJson(route('student.mentorship.alumni.search', ['q' => 'test']))
            ->assertForbidden();
    }

    public function test_mentorship_page_renders_tabbed_layout(): void
    {
        $student = User::factory()->student()->approved()->create();

        $this->actingAs($student)
            ->get(route('student.mentorship.index'))
            ->assertOk()
            ->assertSee('Find a mentor', false)
            ->assertSee('My requests', false)
            ->assertSee('mentorship-tabs', false)
            ->assertSee('selectedMentorCard', false)
            ->assertSee('mentorship-search.js', false)
            ->assertDontSee('mentorshipRequestsPanel', false);
    }

    public function test_mentorship_page_rehydrates_selected_alumni_on_validation_error(): void
    {
        $student = User::factory()->student()->approved()->create();
        $alumni = User::factory()->alumni()->approved()->create(['name' => 'Rehydrated Mentor']);

        $response = $this->actingAs($student)
            ->from(route('student.mentorship.index'))
            ->post(route('student.mentorship.store'), [
                'alumni_id' => $alumni->id,
                'field_of_interest' => '',
                'message' => '',
            ]);

        $response->assertRedirect(route('student.mentorship.index'));
        $response->assertSessionHasErrors(['field_of_interest', 'message']);

        $response = $this->followRedirects($response);
        $response->assertSee('Rehydrated Mentor', false);
        $response->assertSee('AMS_SELECTED_MENTOR', false);
    }

    public function test_mentorship_requests_tab_shows_request_cards(): void
    {
        $student = User::factory()->student()->approved()->create();
        $alumni = User::factory()->alumni()->approved()->create(['name' => 'Card Mentor']);

        MentorshipRequest::create([
            'student_id' => $student->id,
            'alumni_id' => $alumni->id,
            'field_of_interest' => 'Cybersecurity',
            'message' => 'I want to learn about security careers.',
            'status' => 'pending',
        ]);

        $this->actingAs($student)
            ->get(route('student.mentorship.index'))
            ->assertOk()
            ->assertSee('mentorship-request-card', false)
            ->assertSee('Cybersecurity', false)
            ->assertSee('Card Mentor', false);
    }
}
