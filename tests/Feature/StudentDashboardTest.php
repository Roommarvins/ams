<?php

namespace Tests\Feature;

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

    public function test_student_dashboard_renders_portal_shell_and_greeting(): void
    {
        $student = User::factory()->student()->approved()->create([
            'name' => 'Kofi Asante',
        ]);

        $hour = (int) now()->timezone(config('app.timezone'))->format('G');
        $expectedGreeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

        $response = $this->actingAs($student)
            ->get(route('student.dashboard'));

        $response->assertOk();
        $response->assertSee('ams-portal', false);
        $response->assertSee($expectedGreeting, false);
        $response->assertSee('Kofi Asante');
        $response->assertSee('Quick Links');
        $response->assertSee('portal-dashboard-hero', false);
    }
}
