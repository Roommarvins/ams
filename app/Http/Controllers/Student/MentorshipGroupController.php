<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\MentorshipGroup;
use Illuminate\View\View;

class MentorshipGroupController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', MentorshipGroup::class);

        $groups = MentorshipGroup::query()
            ->whereHas('members', fn ($q) => $q->where('user_id', auth()->id()))
            ->with(['mentor', 'conversation'])
            ->withCount('members')
            ->latest()
            ->paginate(10);

        return view('student.mentorship-groups.index', [
            'groups' => $groups,
        ]);
    }
}
