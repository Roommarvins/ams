<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobPostListRequest;
use App\Models\JobPost;
use Illuminate\View\View;

class JobPostController extends Controller
{
    public function index(JobPostListRequest $request): View
    {
        $this->authorize('viewAny', JobPost::class);

        $validated = $request->validated();

        $query = JobPost::with('user')
            ->where('status', 'active')
            ->latest();

        if (! empty($validated['type'])) {
            $query->where('type', $validated['type']);
        }

        return view('jobs.index', [
            'jobs' => $query->paginate(10)->withQueryString(),
            'filters' => $validated,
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
}
