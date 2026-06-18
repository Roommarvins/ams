<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Http\Requests\Alumni\StoreJobPostRequest;
use App\Http\Requests\Alumni\UpdateJobPostRequest;
use App\Models\AuditLog;
use App\Models\JobPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JobPostController extends Controller
{
    public function index(): View
    {
        return view('alumni.jobs.index', [
            'jobs' => auth()->user()->jobPosts()->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', JobPost::class);

        return view('alumni.jobs.create');
    }

    public function store(StoreJobPostRequest $request): RedirectResponse
    {
        $this->authorize('create', JobPost::class);

        $jobPost = auth()->user()->jobPosts()->make($request->validated());
        $jobPost->forceFill(['status' => 'active'])->save();

        AuditLog::record('job.created', $jobPost);

        return redirect()->route('alumni.jobs.index')
            ->with('success', 'Job post created successfully.');
    }

    public function edit(JobPost $jobPost): View
    {
        $this->authorize('update', $jobPost);

        return view('alumni.jobs.edit', ['job' => $jobPost]);
    }

    public function update(UpdateJobPostRequest $request, JobPost $jobPost): RedirectResponse
    {
        $this->authorize('update', $jobPost);

        $jobPost->update($request->validated());

        AuditLog::record('job.updated', $jobPost);

        return redirect()->route('alumni.jobs.index')
            ->with('success', 'Job post updated successfully.');
    }

    public function destroy(JobPost $jobPost): RedirectResponse
    {
        $this->authorize('delete', $jobPost);

        AuditLog::record('job.deleted', $jobPost);

        $jobPost->delete();

        return redirect()->route('alumni.jobs.index')
            ->with('success', 'Job post deleted successfully.');
    }
}
