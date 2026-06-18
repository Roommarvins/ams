@extends('layouts.ams')

@section('title', 'My Opportunities')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h1 class="h3 mb-1">My Opportunities</h1>
        <p class="mb-0 ams-page-subtitle">Manage your submitted job and internship listings.</p>
    </div>
    <a href="{{ route('alumni.jobs.create') }}" class="btn btn-primary btn-sm">
        Post an Opportunity
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Company</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Posted</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jobs as $job)
                    <tr>
                        <td>{{ $job->title }}</td>
                        <td>{{ $job->company }}</td>
                        <td><span class="badge bg-info text-dark">{{ ucfirst($job->type) }}</span></td>
                        <td>
                            <span class="badge {{ $job->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($job->status) }}
                            </span>
                        </td>
                        <td>{{ $job->created_at->format('M d, Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('alumni.jobs.edit', $job) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form method="POST" action="{{ route('alumni.jobs.destroy', $job) }}" class="d-inline" onsubmit="return confirm('Delete this job post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="ams-empty-state">
                                You have not posted any jobs yet.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($jobs->hasPages())
        <div class="card-footer ams-pagination">{{ $jobs->links() }}</div>
    @endif
</div>
@endsection
