<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\AlumniMentorSearchRequest;
use App\Http\Requests\Student\StoreMentorshipRequestRequest;
use App\Models\MentorshipRequest;
use App\Models\User;
use App\Notifications\MentorshipRequestReceived;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MentorshipRequestController extends Controller
{
    private const MAX_PENDING_REQUESTS = 5;

    public function index(): View
    {
        $this->authorize('viewAny', MentorshipRequest::class);

        $selectedAlumni = null;
        $selectedMentorPayload = null;
        if ($alumniId = old('alumni_id')) {
            $selectedAlumni = User::approvedAlumni()
                ->with('alumniProfile')
                ->find($alumniId);

            if ($selectedAlumni) {
                $selectedMentorPayload = [
                    'id' => $selectedAlumni->id,
                    'name' => $selectedAlumni->name,
                    'avatar_url' => $selectedAlumni->avatarUrl(),
                    'initials' => $selectedAlumni->initials(),
                    'company' => $selectedAlumni->alumniProfile?->company,
                    'job_title' => $selectedAlumni->alumniProfile?->job_title,
                    'department' => $selectedAlumni->alumniProfile?->department,
                    'industry' => $selectedAlumni->alumniProfile?->industry,
                    'bio' => $selectedAlumni->alumniProfile?->bio,
                ];
            }
        }

        return view('student.mentorship.index', [
            'requests' => auth()->user()->mentorshipRequestsAsStudent()->with(['alumni.alumniProfile', 'conversation'])->latest()->paginate(10),
            'selectedAlumni' => $selectedAlumni,
            'selectedMentorPayload' => $selectedMentorPayload,
        ]);
    }

    public function searchAlumni(AlumniMentorSearchRequest $request): JsonResponse
    {
        $term = trim((string) $request->validated('q', ''));

        $query = User::approvedAlumni()
            ->with('alumniProfile')
            ->orderBy('name');

        if ($term !== '') {
            $like = '%'.$term.'%';
            $query->where(function ($builder) use ($like) {
                $builder->where('name', 'like', $like)
                    ->orWhereHas('alumniProfile', function ($profile) use ($like) {
                        $profile->where('company', 'like', $like)
                            ->orWhere('job_title', 'like', $like)
                            ->orWhere('department', 'like', $like)
                            ->orWhere('industry', 'like', $like);
                    });
            });
        }

        $alumni = $query->limit(20)->get()->map(fn (User $user) => [
            'id' => $user->id,
            'name' => $user->name,
            'avatar_url' => $user->avatarUrl(),
            'initials' => $user->initials(),
            'company' => $user->alumniProfile?->company,
            'job_title' => $user->alumniProfile?->job_title,
            'department' => $user->alumniProfile?->department,
            'industry' => $user->alumniProfile?->industry,
            'bio' => $user->alumniProfile?->bio,
        ]);

        return response()->json(['data' => $alumni]);
    }

    public function store(StoreMentorshipRequestRequest $request): RedirectResponse
    {
        $this->authorize('create', MentorshipRequest::class);

        $student = auth()->user();
        $validated = $request->validated();
        $alumni = $request->validatedAlumni();

        if ($student->mentorshipRequestsAsStudent()
            ->where('alumni_id', $alumni->id)
            ->where('status', 'pending')
            ->exists()) {
            return back()
                ->withInput()
                ->withErrors(['alumni_id' => 'You already have a pending request with this mentor.']);
        }

        $pendingCount = $student->mentorshipRequestsAsStudent()->where('status', 'pending')->count();
        if ($pendingCount >= self::MAX_PENDING_REQUESTS) {
            return back()
                ->withInput()
                ->withErrors(['alumni_id' => 'You can have at most '.self::MAX_PENDING_REQUESTS.' pending mentorship requests.']);
        }

        $mentorshipRequest = $student->mentorshipRequestsAsStudent()->create([
            ...$validated,
            'status' => 'pending',
        ]);

        $alumni->notify(new MentorshipRequestReceived($mentorshipRequest));

        return redirect()->route('student.mentorship.index')
            ->with('success', 'Mentorship request sent to '.$alumni->name.'.');
    }
}
