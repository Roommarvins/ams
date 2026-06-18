<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreMentorshipRequestRequest;
use App\Models\MentorshipRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MentorshipRequestController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', MentorshipRequest::class);

        return view('student.mentorship.index', [
            'requests' => auth()->user()->mentorshipRequestsAsStudent()->with(['alumni', 'conversation'])->latest()->paginate(10),
        ]);
    }

    public function store(StoreMentorshipRequestRequest $request): RedirectResponse
    {
        $this->authorize('create', MentorshipRequest::class);

        $mentorshipRequest = auth()->user()->mentorshipRequestsAsStudent()->make($request->validated());
        $mentorshipRequest->status = 'pending';
        $mentorshipRequest->save();

        return redirect()->route('student.mentorship.index')
            ->with('success', 'Mentorship request submitted successfully.');
    }
}
