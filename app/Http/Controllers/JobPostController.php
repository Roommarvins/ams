<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobPostListRequest;
use App\Models\JobPost;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class JobPostController extends Controller
{
    public function index(JobPostListRequest $request): View
    {
        $this->authorize('viewAny', JobPost::class);

        $validated = $request->validated();
        $user = auth()->user();

        $query = JobPost::with('user')
            ->where('status', 'active');

        if (! empty($validated['type'])) {
            $query->where('type', $validated['type']);
        }

        $studentDepartment = null;
        $studentProgram = null;

        if ($user->isStudent()) {
            $profile = $user->studentProfile;
            $studentDepartment = $profile?->department;
            $studentProgram = $profile?->program;

            if ($studentDepartment || $studentProgram) {
                $this->applyStudentRecommendationOrder($query, $studentDepartment, $studentProgram);
            } else {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        return view('jobs.index', [
            'jobs' => $query->paginate(10)->withQueryString(),
            'filters' => $validated,
            'studentDepartment' => $studentDepartment,
            'studentProgram' => $studentProgram,
        ]);
    }

    public function show(JobPost $jobPost): View
    {
        $this->authorize('view', $jobPost);

        if ($jobPost->status !== 'active' && ! auth()->user()->isAdmin()) {
            abort(404);
        }

        return view('jobs.show', [
            'job' => $jobPost->load('user'),
        ]);
    }

    private function applyStudentRecommendationOrder(
        Builder $query,
        ?string $department,
        ?string $program,
    ): void {
        $bindings = [];
        $cases = ['CASE'];

        if ($department) {
            $cases[] = 'WHEN target_department IS NOT NULL AND LOWER(target_department) = LOWER(?) THEN 0';
            $bindings[] = $department;
        }

        if ($program) {
            $cases[] = 'WHEN target_program IS NOT NULL AND LOWER(target_program) = LOWER(?) THEN 0';
            $bindings[] = $program;
        }

        $cases[] = 'WHEN target_department IS NULL AND target_program IS NULL THEN 1';
        $cases[] = 'ELSE 2 END';

        $query->orderByRaw(implode(' ', $cases), $bindings)
            ->latest('created_at');
    }
}
