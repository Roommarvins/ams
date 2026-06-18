<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlumniDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_alumni_dashboard(): void
    {
        $this->get(route('alumni.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_student_cannot_access_alumni_dashboard(): void
    {
        $student = User::factory()->student()->approved()->create();

        $this->actingAs($student)
            ->get(route('alumni.dashboard'))
            ->assertForbidden();
    }

    public function test_alumni_dashboard_renders_portal_shell_and_greeting(): void
    {
        $alumni = User::factory()->alumni()->approved()->create([
            'name' => 'Ama Mensah',
        ]);

        $hour = (int) now()->timezone(config('app.timezone'))->format('G');
        $expectedGreeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

        $response = $this->actingAs($alumni)
            ->get(route('alumni.dashboard'));

        $response->assertOk();
        $response->assertSee('ams-portal', false);
        $response->assertSee($expectedGreeting, false);
        $response->assertSee('Ama Mensah');
        $response->assertSee('Quick Links');
        $response->assertSee('portal-dashboard-hero', false);
    }
}
