<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectAnnouncementSubmissionRequest;
use App\Models\Announcement;
use App\Models\AnnouncementSubmission;
use App\Models\AuditLog;
use App\Notifications\AnnouncementSubmissionReviewed;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AnnouncementSubmissionController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', AnnouncementSubmission::class);

        $statusFilter = request()->string('status')->toString() ?: 'pending';

        $query = AnnouncementSubmission::with(['submitter', 'reviewer', 'announcement'])
            ->latest();

        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        return view('admin.announcement-submissions.index', [
            'submissions' => $query->paginate(15)->withQueryString(),
            'statusFilter' => $statusFilter,
            'pendingCount' => AnnouncementSubmission::where('status', AnnouncementSubmission::STATUS_PENDING)->count(),
        ]);
    }

    public function approve(AnnouncementSubmission $announcementSubmission): RedirectResponse
    {
        $this->authorize('review', $announcementSubmission);

        DB::transaction(function () use ($announcementSubmission) {
            $locked = AnnouncementSubmission::lockForUpdate()->findOrFail($announcementSubmission->id);

            if (! $locked->isPending()) {
                return;
            }

            $announcement = Announcement::create([
                'title' => $locked->title,
                'body' => $locked->body,
                'created_by' => auth()->id(),
                'published_at' => now(),
            ]);

            $locked->forceFill([
                'status' => AnnouncementSubmission::STATUS_APPROVED,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'announcement_id' => $announcement->id,
                'rejection_reason' => null,
            ])->save();

            AuditLog::record('announcement_submission.approved', $locked);
            AuditLog::record('announcement.published', $announcement);

            $locked->submitter?->notify(new AnnouncementSubmissionReviewed($locked->fresh(), true));
        });

        return back()->with('success', 'Submission approved and published.');
    }

    public function reject(RejectAnnouncementSubmissionRequest $request, AnnouncementSubmission $announcementSubmission): RedirectResponse
    {
        $this->authorize('review', $announcementSubmission);

        DB::transaction(function () use ($request, $announcementSubmission) {
            $locked = AnnouncementSubmission::lockForUpdate()->findOrFail($announcementSubmission->id);

            if (! $locked->isPending()) {
                return;
            }

            $locked->forceFill([
                'status' => AnnouncementSubmission::STATUS_REJECTED,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'rejection_reason' => $request->validated('rejection_reason'),
            ])->save();

            AuditLog::record('announcement_submission.rejected', $locked);

            $locked->submitter?->notify(new AnnouncementSubmissionReviewed($locked->fresh(), false));
        });

        return back()->with('success', 'Submission rejected.');
    }
}
