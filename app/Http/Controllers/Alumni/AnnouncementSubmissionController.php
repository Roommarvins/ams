<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Http\Requests\Alumni\StoreAnnouncementSubmissionRequest;
use App\Models\AnnouncementSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AnnouncementSubmissionController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', AnnouncementSubmission::class);

        return view('alumni.announcement-submissions.index', [
            'submissions' => auth()->user()->announcementSubmissions()
                ->with(['reviewer', 'announcement'])
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', AnnouncementSubmission::class);

        return view('alumni.announcement-submissions.create');
    }

    public function store(StoreAnnouncementSubmissionRequest $request): RedirectResponse
    {
        $this->authorize('create', AnnouncementSubmission::class);

        AnnouncementSubmission::create([
            'user_id' => auth()->id(),
            'title' => $request->validated('title'),
            'body' => $request->validated('body'),
            'status' => AnnouncementSubmission::STATUS_PENDING,
        ]);

        return redirect()->route('alumni.announcement-submissions.index')
            ->with('success', 'Your announcement was submitted for admin review.');
    }
}
