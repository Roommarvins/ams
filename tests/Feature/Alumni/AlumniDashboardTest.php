<?php

namespace Tests\Feature\Alumni;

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
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get(route('alumni.dashboard'))
            ->assertForbidden();
    }

    public function test_alumni_can_load_dashboard_with_portal_theme(): void
    {
        $alumni = User::factory()->alumni()->approved()->create([
            'name' => 'Jane Alumni',
        ]);

        $response = $this->actingAs($alumni)
            ->get(route('alumni.dashboard'));

        $response->assertOk();
        $response->assertSee('portal-shell', false);
        $response->assertSee('portalSidebar', false);
        $response->assertSee('Hello, Jane', false);
        $response->assertSee('Welcome back to the HTU alumni community.');
        $response->assertSee('admin-greeting', false);
        $response->assertSee('Quick Links');
        $response->assertSee('Latest Announcements');
        $response->assertSee('Discover', false);
        $response->assertSee('Network', false);
        $response->assertSee('Giving', false);
        $response->assertDontSee('Edit Profile', false);
        $response->assertDontSee('Account &amp; Giving', false);
    }
}
