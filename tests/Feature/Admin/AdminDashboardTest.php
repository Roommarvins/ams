<?php

namespace Tests\Feature\Admin;

use App\Models\AnnouncementSubmission;
use App\Models\MentorshipGroup;
use App\Models\MentorshipRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_access_admin_dashboard(): void
    {
        $alumni = User::factory()->alumni()->approved()->create();

        $this->actingAs($alumni)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_load_dashboard_with_hero_charts(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('admin-shell', false);
        $response->assertSee('Hello,', false);
        $response->assertSee($admin->name);
        $response->assertSee('Overview');
        $response->assertSee('New Registrations (Last 6 Months)');
        $response->assertSee('Donations Trend (Last 6 Months)');
        $response->assertSee('Users by Approval Status');
        $response->assertSee('Mentorship Requests by Status');
        $response->assertSee('id="chart-registrations-trend"', false);
        $response->assertSee('id="chart-donations-trend"', false);
        $response->assertSee('admin-chart-hero', false);
        $response->assertSee('More analytics in Reports', false);
        $response->assertSee('chart.js', false);
        $response->assertSee('admin-dashboard-charts.js', false);
        $response->assertSee('initAdminDashboardCharts', false);
        $response->assertSee('"registrationsTrend"', false);
        $response->assertDontSee('Users by Role');
        $response->assertDontSee('id="chart-users-by-role"', false);
        $response->assertDontSee('id="chart-event-registrations"', false);
        $response->assertDontSee('Latest Announcements');
    }

    public function test_dashboard_shows_kpi_strip_and_quick_links(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'));

        $response->assertSee('Registered Users');
        $response->assertSee('Platform accounts');
        $response->assertSee('Pending Approvals');
        $response->assertSee('Verified Graduates');
        $response->assertSee('Official graduation roster');
        $response->assertSee('admin-kpi-strip', false);
        $response->assertSee('data-sparkline', false);
        $response->assertSee('Quick Links');
        $response->assertSee('All Users');
        $response->assertSee('Audit Logs');
        $response->assertSee(route('admin.reports.index'));
    }

    public function test_action_queue_shows_pending_counts_when_seeded(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->student()->create();
        $alumni = User::factory()->alumni()->approved()->create();

        User::factory()->pending()->count(2)->create();

        AnnouncementSubmission::query()->forceCreate([
            'user_id' => $alumni->id,
            'title' => 'Campus Update',
            'body' => 'Details here.',
            'status' => AnnouncementSubmission::STATUS_PENDING,
        ]);
        AnnouncementSubmission::query()->forceCreate([
            'user_id' => $alumni->id,
            'title' => 'Event Notice',
            'body' => 'More details.',
            'status' => AnnouncementSubmission::STATUS_PENDING,
        ]);
        AnnouncementSubmission::query()->forceCreate([
            'user_id' => $alumni->id,
            'title' => 'Job Fair',
            'body' => 'Join us.',
            'status' => AnnouncementSubmission::STATUS_PENDING,
        ]);

        MentorshipGroup::query()->forceCreate([
            'title' => 'Engineering Group',
            'description' => 'Needs mentor',
            'field_of_interest' => 'Engineering',
            'alumni_id' => null,
            'status' => MentorshipGroup::STATUS_PENDING_MENTOR,
            'max_students' => 10,
            'created_by' => $admin->id,
        ]);

        foreach (range(1, 4) as $i) {
            MentorshipRequest::query()->forceCreate([
                'student_id' => $student->id,
                'alumni_id' => $alumni->id,
                'field_of_interest' => 'Software',
                'message' => "Request {$i}",
                'status' => 'pending',
            ]);
        }

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'));

        $response->assertSee('Action Queue');
        $response->assertSee('Pending user approvals');
        $response->assertSee('Announcement submissions');
        $response->assertSee('Groups pending mentor');
        $response->assertSee('Pending mentorship requests');
        $response->assertSee('Pending users', false);
        $response->assertSee('Pending submissions', false);
        $response->assertSee(route('admin.users.pending'));
        $response->assertSee(route('admin.announcement-submissions.index'));
    }
}
