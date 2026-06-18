<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AddMentorshipGroupStudentsRequest;
use App\Http\Requests\Admin\AssignMentorshipGroupMentorRequest;
use App\Http\Requests\Admin\StoreMentorshipGroupRequest;
use App\Http\Requests\Admin\UpdateMentorshipGroupRequest;
use App\Models\MentorshipGroup;
use App\Models\User;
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

        $statusFilter = request()->string('status')->toString();

        $query = MentorshipGroup::with(['mentor', 'creator'])
            ->withCount('members')
            ->latest();

        if ($statusFilter !== '') {
            $query->where('status', $statusFilter);
        }

        return view('admin.mentorship-groups.index', [
            'groups' => $query->paginate(15)->withQueryString(),
            'statusFilter' => $statusFilter ?: null,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', MentorshipGroup::class);

        return view('admin.mentorship-groups.create');
    }

    public function store(StoreMentorshipGroupRequest $request): RedirectResponse
    {
        $this->authorize('create', MentorshipGroup::class);

        $group = $this->groupService->create($request->validated(), $request->user());

        return redirect()->route('admin.mentorship-groups.show', $group)
            ->with('success', 'Mentorship group created.');
    }

    public function show(MentorshipGroup $mentorshipGroup): View
    {
        $this->authorize('view', $mentorshipGroup);

        $mentorshipGroup->load(['mentor', 'creator', 'members.user.studentProfile', 'conversation']);

        $studentsQuery = User::query()
            ->where('role', 'student')
            ->where('status', 'approved')
            ->with('studentProfile')
            ->orderBy('name');

        if ($department = request()->string('department')->toString()) {
            $studentsQuery->whereHas('studentProfile', fn ($q) => $q->where('department', 'like', '%'.$department.'%'));
        }

        $existingMemberIds = $mentorshipGroup->members()->pluck('user_id')->all();

        return view('admin.mentorship-groups.show', [
            'group' => $mentorshipGroup,
            'alumni' => User::approvedAlumni()->orderBy('name')->get(['id', 'name']),
            'availableStudents' => $studentsQuery
                ->whereNotIn('id', $existingMemberIds)
                ->get(['id', 'name']),
            'departmentFilter' => request('department'),
        ]);
    }

    public function edit(MentorshipGroup $mentorshipGroup): View
    {
        $this->authorize('update', $mentorshipGroup);

        return view('admin.mentorship-groups.edit', [
            'group' => $mentorshipGroup,
        ]);
    }

    public function update(UpdateMentorshipGroupRequest $request, MentorshipGroup $mentorshipGroup): RedirectResponse
    {
        $this->authorize('update', $mentorshipGroup);

        $validated = $request->validated();
        $status = $validated['status'] ?? null;
        unset($validated['status']);
        $previousStatus = $mentorshipGroup->status;

        $mentorshipGroup->update($validated);

        if ($status && $status !== $previousStatus) {
            try {
                $this->groupService->updateStatus($mentorshipGroup, $status);
            } catch (InvalidArgumentException $e) {
                return back()->withErrors(['status' => $e->getMessage()])->withInput();
            }
        }

        return redirect()->route('admin.mentorship-groups.show', $mentorshipGroup)
            ->with('success', 'Mentorship group updated.');
    }

    public function destroy(MentorshipGroup $mentorshipGroup): RedirectResponse
    {
        $this->authorize('delete', $mentorshipGroup);

        $mentorshipGroup->delete();

        return redirect()->route('admin.mentorship-groups.index')
            ->with('success', 'Mentorship group deleted.');
    }

    public function assignMentor(AssignMentorshipGroupMentorRequest $request, MentorshipGroup $mentorshipGroup): RedirectResponse
    {
        $this->authorize('assignMentor', $mentorshipGroup);

        $alumni = User::approvedAlumni()->find($request->validated('alumni_id'));

        if (! $alumni) {
            return back()->withErrors(['alumni_id' => 'Selected user must be an approved alumni.']);
        }

        try {
            $this->groupService->assignMentor($mentorshipGroup, $alumni);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['alumni_id' => $e->getMessage()]);
        }

        return back()->with('success', 'Mentor assigned. Awaiting alumni acceptance.');
    }

    public function addStudents(AddMentorshipGroupStudentsRequest $request, MentorshipGroup $mentorshipGroup): RedirectResponse
    {
        $this->authorize('manageStudents', $mentorshipGroup);

        try {
            $added = $this->groupService->addStudents($mentorshipGroup, $request->validated('student_ids'));
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['student_ids' => $e->getMessage()]);
        }

        return back()->with('success', $added > 0 ? "{$added} student(s) added to the group." : 'No new students were added.');
    }

    public function removeStudent(MentorshipGroup $mentorshipGroup, User $user): RedirectResponse
    {
        $this->authorize('manageStudents', $mentorshipGroup);

        if (! $user->isStudent()) {
            return back()->withErrors(['student' => 'Only student members can be removed.']);
        }

        try {
            $this->groupService->removeStudent($mentorshipGroup, $user);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['student' => $e->getMessage()]);
        }

        return back()->with('success', 'Student removed from group.');
    }
}
