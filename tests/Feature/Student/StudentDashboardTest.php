<?php

namespace Tests\Feature\Student;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_student_dashboard(): void
    {
        $this->get(route('student.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_alumni_cannot_access_student_dashboard(): void
    {
        $alumni = User::factory()->alumni()->approved()->create();

        $this->actingAs($alumni)
            ->get(route('student.dashboard'))
            ->assertForbidden();
    }

    public function test_student_can_load_dashboard_with_portal_theme(): void
    {
        $student = User::factory()->student()->create([
            'name' => 'Kwame Student',
        ]);

        $response = $this->actingAs($student)
            ->get(route('student.dashboard'));

        $response->assertOk();
        $response->assertSee('portal-shell', false);
        $response->assertSee('portalSidebar', false);
        $response->assertSee('Hello, Kwame', false);
        $response->assertSee('Welcome back to the HTU student community.');
        $response->assertSee('admin-greeting', false);
        $response->assertSee('Quick Links');
        $response->assertSee('Latest Announcements');
        $response->assertSee('Discover', false);
        $response->assertSee('Mentorship', false);
        $response->assertDontSee('Edit Profile', false);
    }
}
