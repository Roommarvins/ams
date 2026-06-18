<?php

namespace App\Http\Controllers;

use App\Models\AnnouncementSubmission;
use App\Models\Donation;
use App\Models\Event;
use App\Models\MentorshipGroup;
use App\Models\MentorshipRequest;
use App\Models\User;
use App\Models\VerifiedGraduate;
use App\Services\AdminDashboardChartService;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(AdminDashboardChartService $chartService): View
    {
        $stats = [
            'users' => User::count(),
            'pending' => User::where('status', 'pending')->count(),
            'events' => Event::count(),
            'mentorship_pending' => MentorshipRequest::where('status', 'pending')->count(),
            'groups_pending_mentor' => MentorshipGroup::where('status', MentorshipGroup::STATUS_PENDING_MENTOR)->count(),
            'submission_pending' => AnnouncementSubmission::where('status', AnnouncementSubmission::STATUS_PENDING)->count(),
            'donations_total' => Donation::sum('amount'),
            'donations_count' => Donation::count(),
            'verified_graduates' => VerifiedGraduate::count(),
        ];

        return view('dashboards.admin', [
            'stats' => $stats,
            'charts' => $chartService->getLandingCharts(),
            'kpiMetrics' => $chartService->getKpiMetrics(),
            'actionItems' => $this->buildActionItems($stats),
            'recentPendingUsers' => User::query()
                ->where('status', 'pending')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }

    /**
     * @param  array<string, int|float>  $stats
     * @return list<array{label: string, route: string, count: int}>
     */
    private function buildActionItems(array $stats): array
    {
        return [
            [
                'label' => 'Pending user approvals',
                'route' => route('admin.users.pending'),
                'count' => (int) $stats['pending'],
            ],
            [
                'label' => 'Announcement submissions',
                'route' => route('admin.announcement-submissions.index'),
                'count' => (int) $stats['submission_pending'],
            ],
            [
                'label' => 'Groups pending mentor',
                'route' => route('admin.mentorship-groups.index'),
                'count' => (int) $stats['groups_pending_mentor'],
            ],
            [
                'label' => 'Pending mentorship requests',
                'route' => route('admin.mentorship.index'),
                'count' => (int) $stats['mentorship_pending'],
            ],
        ];
    }
}
