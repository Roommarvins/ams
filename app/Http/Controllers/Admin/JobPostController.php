<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreJobPostRequest;
use App\Http\Requests\Admin\UpdateJobPostRequest;
use App\Models\AuditLog;
use App\Models\JobPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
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

    public function create(): View
    {
        $this->authorize('create', JobPost::class);

        return view('admin.jobs.create');
    }

    public function store(StoreJobPostRequest $request): RedirectResponse
    {
        $this->authorize('create', JobPost::class);

        $data = $request->validated();
        unset($data['flyer']);

        if ($request->hasFile('flyer')) {
            $data['flyer_path'] = $request->file('flyer')->store('job-posts/flyers', 'public');
        }

        $jobPost = auth()->user()->jobPosts()->make($data);
        $jobPost->forceFill(['status' => 'active'])->save();

        AuditLog::record('job.created', $jobPost);

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Job post created successfully.');
    }

    public function edit(JobPost $jobPost): View
    {
        $this->authorize('update', $jobPost);

        return view('admin.jobs.edit', ['job' => $jobPost]);
    }

    public function update(UpdateJobPostRequest $request, JobPost $jobPost): RedirectResponse
    {
        $this->authorize('update', $jobPost);

        $data = $request->validated();
        unset($data['flyer']);

        if ($request->hasFile('flyer')) {
            if ($jobPost->flyer_path) {
                Storage::disk('public')->delete($jobPost->flyer_path);
            }

            $data['flyer_path'] = $request->file('flyer')->store('job-posts/flyers', 'public');
        }

        $jobPost->update($data);

        AuditLog::record('job.updated', $jobPost);

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Job post updated successfully.');
    }

    public function destroy(JobPost $jobPost): RedirectResponse
    {
        $this->authorize('delete', $jobPost);

        AuditLog::record('job.deleted', $jobPost);

        if ($jobPost->flyer_path) {
            Storage::disk('public')->delete($jobPost->flyer_path);
        }

        $jobPost->delete();

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Job post deleted successfully.');
    }
}
