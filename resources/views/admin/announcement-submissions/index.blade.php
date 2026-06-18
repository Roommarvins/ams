@extends('layouts.admin')

@section('title', 'Announcement Submissions')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <h1 class="h3 mb-1">Pending Submissions</h1>
        <p class="mb-0 ams-page-subtitle">Review alumni-submitted announcements before publishing.</p>
    </div>
    @if($pendingCount > 0)
        <span class="badge bg-warning text-dark">{{ $pendingCount }} pending</span>
    @endif
</div>

<div class="card admin-card mb-4">
    <div class="card-body p-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="pending" @selected($statusFilter === 'pending')>Pending</option>
                    <option value="approved" @selected($statusFilter === 'approved')>Approved</option>
                    <option value="rejected" @selected($statusFilter === 'rejected')>Rejected</option>
                    <option value="all" @selected($statusFilter === 'all')>All</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            </div>
        </form>
    </div>
</div>

@foreach($submissions as $submission)
    <div class="card admin-card mb-3">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                <div>
                    <h2 class="h5 mb-1">{{ $submission->title }}</h2>
                    <p class="small text-muted mb-0">By {{ $submission->submitter->name }} · {{ $submission->created_at->format('M d, Y') }}</p>
                </div>
                <span class="badge bg-secondary">{{ ucfirst($submission->status) }}</span>
            </div>
            <p class="mb-3">{{ $submission->body }}</p>

            @if($submission->isPending())
                <div class="d-flex flex-wrap gap-2 align-items-start">
                    <form method="POST" action="{{ route('admin.announcement-submissions.approve', $submission) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success btn-sm">Approve & publish</button>
                    </form>
                    <form method="POST" action="{{ route('admin.announcement-submissions.reject', $submission) }}" class="d-flex flex-wrap gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="rejection_reason" class="form-control form-control-sm" placeholder="Rejection reason" required maxlength="2000" style="min-width: 220px;">
                        <button type="submit" class="btn btn-outline-danger btn-sm">Reject</button>
                    </form>
                </div>
            @elseif($submission->status === 'rejected' && $submission->rejection_reason)
                <p class="small text-danger mb-0"><strong>Reason:</strong> {{ $submission->rejection_reason }}</p>
            @elseif($submission->announcement)
                <a href="{{ route('announcements.show', $submission->announcement) }}" class="btn btn-sm btn-outline-primary">View published announcement</a>
            @endif
        </div>
    </div>
@endforeach

@if($submissions->isEmpty())
    <div class="card admin-card"><div class="ams-empty-state">No submissions found.</div></div>
@endif

@if($submissions->hasPages())
    <div class="mt-3 ams-pagination">{{ $submissions->links() }}</div>
@endif
@endsection
