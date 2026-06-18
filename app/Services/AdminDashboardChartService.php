<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\MentorshipGroup;
use App\Models\MentorshipRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AdminDashboardChartService
{
    private const ROLE_LABELS = [
        'admin' => 'Admin',
        'alumni' => 'Alumni',
        'student' => 'Student',
    ];

    private const STATUS_LABELS = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ];

    private const MENTORSHIP_REQUEST_LABELS = [
        'pending' => 'Pending',
        'accepted' => 'Accepted',
        'declined' => 'Declined',
        'completed' => 'Completed',
    ];

    private const MENTORSHIP_GROUP_LABELS = [
        'draft' => 'Draft',
        'pending_mentor' => 'Pending Mentor',
        'active' => 'Active',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    private const PAYMENT_METHOD_LABELS = [
        'cash' => 'Cash',
        'bank' => 'Bank Transfer',
        'mobile_money' => 'Mobile Money',
        'paystack' => 'Paystack',
    ];

    /** @var list<string> */
    private const CHART_COLORS = [
        '#6A67CE',
        '#8B88E0',
        '#A5A3E8',
        '#4F4CA8',
        '#7C79D4',
        '#B8B6EF',
        '#3D3A9E',
        '#9E9BEC',
    ];

    public function getCharts(int $months = 6): array
    {
        return [
            'usersByRole' => $this->usersByRole(),
            'usersByStatus' => $this->usersByStatus(),
            'registrationsTrend' => $this->registrationsTrend($months),
            'donationsTrend' => $this->donationsTrend($months),
            'donationsByPaymentMethod' => $this->donationsByPaymentMethod(),
            'mentorshipRequestsByStatus' => $this->mentorshipRequestsByStatus(),
            'mentorshipGroupsByStatus' => $this->mentorshipGroupsByStatus(),
            'eventRegistrationsTrend' => $this->eventRegistrationsTrend($months),
        ];
    }

    /**
     * Subset of charts for the admin dashboard landing page.
     */
    public function getLandingCharts(int $months = 6): array
    {
        $charts = $this->getCharts($months);

        return [
            'registrationsTrend' => $charts['registrationsTrend'],
            'donationsTrend' => $charts['donationsTrend'],
            'usersByStatus' => $charts['usersByStatus'],
            'mentorshipRequestsByStatus' => $charts['mentorshipRequestsByStatus'],
        ];
    }

    /**
     * KPI sparkline data and month-over-month deltas for the admin dashboard.
     *
     * @return array<string, array{sparklineData: list<int|float>, deltaPercent: float, deltaPositive: bool}>
     */
    public function getKpiMetrics(int $months = 6): array
    {
        $range = $this->monthRange($months);
        $registrations = $this->fillMonthlyData(
            $this->monthlyCounts(User::query(), 'created_at', $range['start']),
            $range['keys'],
        );
        $pendingRegistrations = $this->fillMonthlyData(
            $this->monthlyCounts(User::query()->where('status', 'pending'), 'created_at', $range['start']),
            $range['keys'],
        );
        $eventsMonthly = $this->fillMonthlyData(
            $this->monthlyCounts(Event::query(), 'created_at', $range['start']),
            $range['keys'],
        );
        $donationsChart = $this->donationsTrend($months);
        $donationAmounts = $donationsChart['datasets'][1]['data'] ?? [];

        return [
            'users' => $this->formatKpiMetric($registrations),
            'pending' => $this->formatKpiMetric($pendingRegistrations),
            'donations' => $this->formatKpiMetric($donationAmounts),
            'events' => $this->formatKpiMetric($eventsMonthly),
        ];
    }

    /**
     * @param  list<int|float>  $sparklineData
     * @return array{sparklineData: list<int|float>, deltaPercent: float, deltaPositive: bool}
     */
    private function formatKpiMetric(array $sparklineData): array
    {
        return array_merge(
            $this->monthOverMonthDelta($sparklineData),
            ['sparklineData' => $sparklineData],
        );
    }

    /**
     * @param  list<int|float>  $data
     * @return array{deltaPercent: float, deltaPositive: bool}
     */
    private function monthOverMonthDelta(array $data): array
    {
        $count = count($data);

        if ($count < 2) {
            return ['deltaPercent' => 0.0, 'deltaPositive' => true];
        }

        $current = (float) $data[$count - 1];
        $previous = (float) $data[$count - 2];

        if ($previous == 0.0) {
            $delta = $current > 0 ? 100.0 : 0.0;
        } else {
            $delta = round((($current - $previous) / $previous) * 100, 1);
        }

        return [
            'deltaPercent' => abs($delta),
            'deltaPositive' => $delta >= 0,
        ];
    }

    /**
     * @return array{labels: list<string>, data: list<int>, colors: list<string>}
     */
    private function usersByRole(): array
    {
        $counts = User::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        return $this->singleDatasetChart(
            array_keys(self::ROLE_LABELS),
            fn (string $key) => (int) ($counts[$key] ?? 0),
            fn (string $key) => self::ROLE_LABELS[$key],
        );
    }

    /**
     * @return array{labels: list<string>, data: list<int>, colors: list<string>}
     */
    private function usersByStatus(): array
    {
        $counts = User::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return $this->singleDatasetChart(
            array_keys(self::STATUS_LABELS),
            fn (string $key) => (int) ($counts[$key] ?? 0),
            fn (string $key) => self::STATUS_LABELS[$key],
        );
    }

    /**
     * @return array{labels: list<string>, data: list<int>, colors: list<string>}
     */
    private function registrationsTrend(int $months): array
    {
        $range = $this->monthRange($months);
        $counts = $this->monthlyCounts(User::query(), 'created_at', $range['start']);

        return [
            'labels' => $range['labels'],
            'data' => $this->fillMonthlyData($counts, $range['keys']),
            'colors' => [self::CHART_COLORS[0]],
        ];
    }

    /**
     * @return array{labels: list<string>, datasets: list<array<string, mixed>>}
     */
    private function donationsTrend(int $months): array
    {
        $range = $this->monthRange($months);
        $monthExpr = $this->monthExpression('created_at');

        $rows = Donation::query()
            ->where('created_at', '>=', $range['start'])
            ->selectRaw("{$monthExpr} as month")
            ->selectRaw('COUNT(*) as donation_count')
            ->selectRaw('COALESCE(SUM(amount), 0) as donation_amount')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        $counts = [];
        $amounts = [];

        foreach ($range['keys'] as $key) {
            $row = $rows->get($key);
            $counts[] = (int) ($row->donation_count ?? 0);
            $amounts[] = round((float) ($row->donation_amount ?? 0), 2);
        }

        return [
            'labels' => $range['labels'],
            'datasets' => [
                [
                    'label' => 'Donation Count',
                    'data' => $counts,
                    'type' => 'bar',
                    'backgroundColor' => self::CHART_COLORS[0].'CC',
                    'borderColor' => self::CHART_COLORS[0],
                    'borderWidth' => 1,
                    'yAxisID' => 'y',
                ],
                [
                    'label' => 'Amount (GHS)',
                    'data' => $amounts,
                    'type' => 'line',
                    'backgroundColor' => self::CHART_COLORS[3].'33',
                    'borderColor' => self::CHART_COLORS[3],
                    'borderWidth' => 2,
                    'fill' => false,
                    'tension' => 0.3,
                    'yAxisID' => 'y1',
                ],
            ],
        ];
    }

    /**
     * @return array{labels: list<string>, data: list<int>, colors: list<string>}
     */
    private function donationsByPaymentMethod(): array
    {
        $counts = Donation::query()
            ->selectRaw('payment_method, COUNT(*) as total')
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method');

        return $this->singleDatasetChart(
            array_keys(self::PAYMENT_METHOD_LABELS),
            fn (string $key) => (int) ($counts[$key] ?? 0),
            fn (string $key) => self::PAYMENT_METHOD_LABELS[$key],
        );
    }

    /**
     * @return array{labels: list<string>, data: list<int>, colors: list<string>}
     */
    private function mentorshipRequestsByStatus(): array
    {
        $counts = MentorshipRequest::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return $this->singleDatasetChart(
            array_keys(self::MENTORSHIP_REQUEST_LABELS),
            fn (string $key) => (int) ($counts[$key] ?? 0),
            fn (string $key) => self::MENTORSHIP_REQUEST_LABELS[$key],
        );
    }

    /**
     * @return array{labels: list<string>, data: list<int>, colors: list<string>}
     */
    private function mentorshipGroupsByStatus(): array
    {
        $counts = MentorshipGroup::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return $this->singleDatasetChart(
            array_keys(self::MENTORSHIP_GROUP_LABELS),
            fn (string $key) => (int) ($counts[$key] ?? 0),
            fn (string $key) => self::MENTORSHIP_GROUP_LABELS[$key],
        );
    }

    /**
     * @return array{labels: list<string>, data: list<int>, colors: list<string>}
     */
    private function eventRegistrationsTrend(int $months): array
    {
        $range = $this->monthRange($months);
        $counts = $this->monthlyCounts(EventRegistration::query(), 'created_at', $range['start']);

        return [
            'labels' => $range['labels'],
            'data' => $this->fillMonthlyData($counts, $range['keys']),
            'colors' => [self::CHART_COLORS[4]],
        ];
    }

    /**
     * @param  list<string>  $keys
     * @return array{labels: list<string>, data: list<int>, colors: list<string>}
     */
    private function singleDatasetChart(array $keys, callable $valueResolver, callable $labelResolver): array
    {
        $labels = [];
        $data = [];
        $colors = [];

        foreach ($keys as $index => $key) {
            $labels[] = $labelResolver($key);
            $data[] = $valueResolver($key);
            $colors[] = self::CHART_COLORS[$index % count(self::CHART_COLORS)];
        }

        return [
            'labels' => $labels,
            'data' => $data,
            'colors' => $colors,
        ];
    }

    /**
     * @return array{keys: list<string>, labels: list<string>, start: Carbon}
     */
    private function monthRange(int $months): array
    {
        $keys = [];
        $labels = [];
        $start = now()->startOfMonth()->subMonths($months - 1);

        for ($i = 0; $i < $months; $i++) {
            $month = $start->copy()->addMonths($i);
            $keys[] = $month->format('Y-m');
            $labels[] = $month->format('M Y');
        }

        return [
            'keys' => $keys,
            'labels' => $labels,
            'start' => $start,
        ];
    }

    private function monthExpression(string $column): string
    {
        $driver = User::query()->getConnection()->getDriverName();

        return match ($driver) {
            'sqlite' => "strftime('%Y-%m', {$column})",
            'pgsql' => "TO_CHAR({$column}, 'YYYY-MM')",
            default => "DATE_FORMAT({$column}, '%Y-%m')",
        };
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<\Illuminate\Database\Eloquent\Model>  $query
     * @return Collection<string, int>
     */
    private function monthlyCounts($query, string $column, Carbon $start): Collection
    {
        $monthExpr = $this->monthExpression($column);

        return $query
            ->where($column, '>=', $start)
            ->selectRaw("{$monthExpr} as month")
            ->selectRaw('COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->map(fn ($total) => (int) $total);
    }

    /**
     * @param  Collection<string, int>  $counts
     * @param  list<string>  $keys
     * @return list<int>
     */
    private function fillMonthlyData(Collection $counts, array $keys): array
    {
        return array_map(
            fn (string $key) => (int) ($counts[$key] ?? 0),
            $keys,
        );
    }
}
