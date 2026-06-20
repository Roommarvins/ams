<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DonationListRequest;
use App\Models\Donation;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\JobPost;
use App\Models\MentorshipRequest;
use App\Models\User;
use App\Models\VerifiedGraduate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewReports', User::class);
        $usersByRole = User::selectRaw('role, count(*) as count')
            ->groupBy('role')
            ->pluck('count', 'role');

        $mentorshipByStatus = MentorshipRequest::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $maxMentorship = $mentorshipByStatus->max() ?: 1;

        return view('admin.reports.index', [
            'stats' => [
                'users_total' => User::count(),
                'verified_graduates' => VerifiedGraduate::count(),
                'users_by_role' => $usersByRole,
                'alumni_count' => User::where('role', 'alumni')->where('status', 'approved')->count(),
                'student_count' => User::where('role', 'student')->where('status', 'approved')->count(),
                'pending_approvals' => User::where('status', 'pending')->count(),
                'events_count' => Event::count(),
                'rsvps_total' => EventRegistration::where('status', 'registered')->count(),
                'jobs_active' => JobPost::where('status', 'active')->count(),
                'donations_total' => Donation::sum('amount'),
                'donations_count' => Donation::count(),
                'mentorship_total' => MentorshipRequest::count(),
            ],
            'mentorshipByStatus' => $mentorshipByStatus,
            'maxMentorship' => $maxMentorship,
        ]);
    }

    public function exportAlumni(): StreamedResponse
    {
        $this->authorize('viewReports', User::class);

        $filename = 'alumni-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Email', 'Department', 'Graduation Year', 'Status']);

            User::where('role', 'alumni')
                ->with('alumniProfile')
                ->orderBy('name')
                ->chunk(100, function ($users) use ($handle) {
                    foreach ($users as $user) {
                        fputcsv($handle, [
                            $user->name,
                            $user->email,
                            $user->alumniProfile?->department ?? '',
                            $user->alumniProfile?->graduation_year ?? '',
                            $user->status,
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function exportDonations(DonationListRequest $request): StreamedResponse
    {
        $this->authorize('viewReports', User::class);

        return app(DonationController::class)->export($request);
    }
}
