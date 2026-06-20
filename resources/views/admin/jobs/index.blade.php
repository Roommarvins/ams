@extends('layouts.admin')

@section('title', 'Manage Jobs')

@section('content')
@include('partials.admin.page-header', [
    'title' => 'Job Posts',
    'subtitle' => 'Post, review, and moderate job listings for the community.',
])
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.jobs.create') }}" class="btn btn-primary btn-sm">
        Post Job
    </a>
</div>

<div class="admin-card glass-table-wrap">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Company</th>
                    <th>Type</th>
                    <th>Posted By</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jobs as $job)
                    <tr>
                        <td class="fw-semibold">{{ $job->title }}</td>
                        <td>{{ $job->company }}</td>
                        <td><span class="admin-badge admin-badge--pill admin-badge--role-alumni">{{ ucfirst($job->type) }}</span></td>
                        <td>
                            <div class="admin-user-cell">
                                @include('partials.avatar-initials', ['user' => $job->user, 'size' => 'sm'])
                                <div class="admin-user-cell__name">{{ $job->user->name }}</div>
                            </div>
                        </td>
                        <td>@include('partials.admin.status-badge', ['status' => $job->status])</td>
                        <td class="text-end">
                            <a href="{{ route('admin.jobs.edit', $job) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.jobs.destroy', $job) }}" class="d-inline" onsubmit="return confirm('Delete this job post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted p-4">No job posts yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($jobs->hasPages())
        <div class="card-footer ams-pagination">{{ $jobs->links() }}</div>
    @endif
</div>
@endsection
