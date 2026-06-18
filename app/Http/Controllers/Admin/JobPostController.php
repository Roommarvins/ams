<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateJobPostRequest;
use App\Models\AuditLog;
use App\Models\JobPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JobPostController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', JobPost::class);

        return view('admin.jobs.index', [
            'jobs' => JobPost::with('user')->latest()->paginate(15),
        ]);
    }

    public function edit(JobPost $jobPost): View
    {
        $this->authorize('update', $jobPost);

        return view('admin.jobs.edit', ['job' => $jobPost]);
    }

    public function update(UpdateJobPostRequest $request, JobPost $jobPost): RedirectResponse
    {
        $this->authorize('update', $jobPost);

        $jobPost->update($request->validated());

        AuditLog::record('job.updated', $jobPost);

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Job post updated successfully.');
    }

    public function destroy(JobPost $jobPost): RedirectResponse
    {
        $this->authorize('delete', $jobPost);

        AuditLog::record('job.deleted', $jobPost);

        $jobPost->delete();

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Job post deleted successfully.');
    }
}
