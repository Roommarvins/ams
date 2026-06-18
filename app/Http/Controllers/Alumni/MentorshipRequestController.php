<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\MentorshipRequest;
use App\Notifications\MentorshipRequestStatusChanged;
use App\Services\ConversationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MentorshipRequestController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', MentorshipRequest::class);

        return view('alumni.mentorship.index', [
            'requests' => auth()->user()->mentorshipRequestsAsAlumni()
                ->with(['student', 'conversation'])
                ->latest()
                ->paginate(10),
        ]);
    }

    public function accept(MentorshipRequest $mentorshipRequest, ConversationService $conversationService): RedirectResponse
    {
        $this->authorize('respond', $mentorshipRequest);

        $accepted = DB::transaction(function () use ($mentorshipRequest, $conversationService) {
            $locked = MentorshipRequest::lockForUpdate()->find($mentorshipRequest->id);

            if (! $locked || ! $locked->isPending() || $locked->alumni_id !== auth()->id()) {
                return false;
            }

            $locked->forceFill(['status' => 'accepted'])->save();
            AuditLog::record('mentorship.accepted', $locked);
            $conversationService->createForMentorship($locked);

            return true;
        });

        if (! $accepted) {
            return redirect()->route('alumni.mentorship.index')
                ->with('error', 'This mentorship request is no longer pending.');
        }

        $mentorshipRequest->refresh();
        $mentorshipRequest->student?->notify(new MentorshipRequestStatusChanged($mentorshipRequest, 'accepted'));

        return redirect()->route('alumni.mentorship.index')
            ->with('success', 'Mentorship request accepted.');
    }

    public function decline(MentorshipRequest $mentorshipRequest): RedirectResponse
    {
        $this->authorize('respond', $mentorshipRequest);

        $declined = DB::transaction(function () use ($mentorshipRequest) {
            $locked = MentorshipRequest::lockForUpdate()->find($mentorshipRequest->id);

            if (! $locked || ! $locked->isPending() || $locked->alumni_id !== auth()->id()) {
                return false;
            }

            $locked->forceFill(['status' => 'declined'])->save();
            AuditLog::record('mentorship.declined', $locked);

            return true;
        });

        if (! $declined) {
            return redirect()->route('alumni.mentorship.index')
                ->with('error', 'This mentorship request is no longer pending.');
        }

        $mentorshipRequest->refresh();
        $mentorshipRequest->student?->notify(new MentorshipRequestStatusChanged($mentorshipRequest, 'declined'));

        return redirect()->route('alumni.mentorship.index')
            ->with('success', 'Mentorship request declined.');
    }
}
