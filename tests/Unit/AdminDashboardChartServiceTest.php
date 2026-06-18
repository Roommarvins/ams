<?php

namespace Tests\Unit;

use App\Models\Donation;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\MentorshipGroup;
use App\Models\MentorshipRequest;
use App\Models\User;
use App\Services\AdminDashboardChartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardChartServiceTest extends TestCase
{
    use RefreshDatabase;

    private AdminDashboardChartService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(AdminDashboardChartService::class);
    }

    public function test_returns_all_expected_chart_keys(): void
    {
        $charts = $this->service->getCharts();

        $this->assertArrayHasKey('usersByRole', $charts);
        $this->assertArrayHasKey('usersByStatus', $charts);
        $this->assertArrayHasKey('registrationsTrend', $charts);
        $this->assertArrayHasKey('donationsTrend', $charts);
        $this->assertArrayHasKey('donationsByPaymentMethod', $charts);
        $this->assertArrayHasKey('mentorshipRequestsByStatus', $charts);
        $this->assertArrayHasKey('mentorshipGroupsByStatus', $charts);
        $this->assertArrayHasKey('eventRegistrationsTrend', $charts);
    }

    public function test_landing_charts_returns_dashboard_subset_only(): void
    {
        $charts = $this->service->getLandingCharts();

        $this->assertSame(
            ['registrationsTrend', 'donationsTrend', 'usersByStatus', 'mentorshipRequestsByStatus'],
            array_keys($charts),
        );
        $this->assertArrayNotHasKey('usersByRole', $charts);
        $this->assertArrayNotHasKey('eventRegistrationsTrend', $charts);
    }

    public function test_users_by_role_chart_has_expected_structure_and_counts(): void
    {
        User::factory()->admin()->create();
        User::factory()->alumni()->approved()->create();
        User::factory()->student()->create();

        $chart = $this->service->getCharts()['usersByRole'];

        $this->assertSame(['Admin', 'Alumni', 'Student'], $chart['labels']);
        $this->assertSame([1, 1, 1], $chart['data']);
        $this->assertCount(3, $chart['colors']);
    }

    public function test_users_by_status_chart_handles_empty_data_with_zeros(): void
    {
        $chart = $this->service->getCharts()['usersByStatus'];

        $this->assertSame(['Pending', 'Approved', 'Rejected'], $chart['labels']);
        $this->assertSame([0, 0, 0], $chart['data']);
    }

    public function test_registrations_trend_returns_six_month_labels(): void
    {
        User::factory()->alumni()->approved()->create([
            'created_at' => now()->subMonths(2)->startOfMonth()->addDays(3),
        ]);

        $chart = $this->service->getCharts()['registrationsTrend'];

        $this->assertCount(6, $chart['labels']);
        $this->assertCount(6, $chart['data']);
        $this->assertSame(1, array_sum($chart['data']));
    }

    public function test_donations_trend_returns_dual_datasets(): void
    {
        $alumni = User::factory()->alumni()->approved()->create();

        Donation::query()->forceCreate([
            'user_id' => $alumni->id,
            'amount' => 100.50,
            'purpose' => 'Scholarship',
            'payment_method' => 'cash',
            'payment_status' => 'completed',
            'receipt_number' => 'DON-TEST-0001',
            'donated_at' => now(),
            'created_at' => now()->subMonth(),
            'updated_at' => now()->subMonth(),
        ]);

        $chart = $this->service->getCharts()['donationsTrend'];

        $this->assertCount(6, $chart['labels']);
        $this->assertCount(2, $chart['datasets']);
        $this->assertSame('Donation Count', $chart['datasets'][0]['label']);
        $this->assertSame('Amount (GHS)', $chart['datasets'][1]['label']);
        $this->assertSame(1, array_sum($chart['datasets'][0]['data']));
        $this->assertSame(100.5, array_sum($chart['datasets'][1]['data']));
    }

    public function test_donations_by_payment_method_chart_includes_all_methods(): void
    {
        $chart = $this->service->getCharts()['donationsByPaymentMethod'];

        $this->assertSame(
            ['Cash', 'Bank Transfer', 'Mobile Money', 'Paystack'],
            $chart['labels'],
        );
        $this->assertSame([0, 0, 0, 0], $chart['data']);
    }

    public function test_mentorship_and_event_charts_return_expected_labels(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->student()->create();
        $alumni = User::factory()->alumni()->approved()->create();
        $event = Event::query()->forceCreate([
            'title' => 'Alumni Meetup',
            'description' => 'Networking',
            'venue' => 'HTU',
            'event_date' => now()->addWeek(),
            'capacity' => 50,
            'created_by' => $admin->id,
        ]);

        MentorshipRequest::query()->forceCreate([
            'student_id' => $student->id,
            'alumni_id' => $alumni->id,
            'field_of_interest' => 'Software',
            'message' => 'Looking for guidance.',
            'status' => 'pending',
        ]);

        MentorshipGroup::query()->forceCreate([
            'title' => 'Tech Mentorship',
            'description' => 'Group mentoring',
            'field_of_interest' => 'Software',
            'alumni_id' => $alumni->id,
            'status' => MentorshipGroup::STATUS_ACTIVE,
            'max_students' => 10,
            'created_by' => $admin->id,
        ]);

        EventRegistration::query()->forceCreate([
            'event_id' => $event->id,
            'user_id' => $student->id,
            'status' => 'registered',
        ]);

        $charts = $this->service->getCharts();

        $this->assertSame(
            ['Pending', 'Accepted', 'Declined', 'Completed'],
            $charts['mentorshipRequestsByStatus']['labels'],
        );
        $this->assertSame(1, $charts['mentorshipRequestsByStatus']['data'][0]);

        $this->assertSame(
            ['Draft', 'Pending Mentor', 'Active', 'Completed', 'Cancelled'],
            $charts['mentorshipGroupsByStatus']['labels'],
        );
        $this->assertSame(1, $charts['mentorshipGroupsByStatus']['data'][2]);

        $this->assertCount(6, $charts['eventRegistrationsTrend']['labels']);
        $this->assertSame(1, array_sum($charts['eventRegistrationsTrend']['data']));
    }
}
