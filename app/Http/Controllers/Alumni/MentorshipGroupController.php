<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\MentorshipGroup;
use App\Services\MentorshipGroupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use InvalidArgumentException;

class MentorshipGroupController extends Controller
{
    public function __construct(
        private MentorshipGroupService $groupService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', MentorshipGroup::class);

        $user = auth()->user();

        $groups = MentorshipGroup::query()
            ->where('alumni_id', $user->id)
            ->with(['members.user', 'conversation'])
            ->withCount('members')
            ->latest()
            ->paginate(10);

        return view('alumni.mentorship-groups.index', [
            'groups' => $groups,
        ]);
    }

    public function accept(MentorshipGroup $mentorshipGroup): RedirectResponse
    {
        $this->authorize('respondAsMentor', $mentorshipGroup);

        try {
            $group = $this->groupService->acceptAsMentor($mentorshipGroup, auth()->user());
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('conversations.show', $group->conversation)
            ->with('success', 'You are now mentoring this group. Group chat is ready.');
    }

    public function decline(MentorshipGroup $mentorshipGroup): RedirectResponse
    {
        $this->authorize('respondAsMentor', $mentorshipGroup);

        try {
            $this->groupService->declineAsMentor($mentorshipGroup, auth()->user());
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Mentor role declined.');
    }
}
