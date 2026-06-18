@extends('layouts.ams')

@section('title', 'My Submissions')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <h1 class="h3 mb-1">My Announcement Submissions</h1>
        <p class="mb-0 ams-page-subtitle">Submissions are reviewed by admin before publishing.</p>
    </div>
    <a href="{{ route('alumni.announcement-submissions.create') }}" class="btn btn-primary">Submit announcement</a>
</div>

@foreach($submissions as $submission)
    <div class="card mb-3">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                <h2 class="h5 mb-0">{{ $submission->title }}</h2>
                <span class="badge bg-secondary">{{ ucfirst($submission->status) }}</span>
            </div>
            <p class="small text-muted mb-2">Submitted {{ $submission->created_at->format('M d, Y') }}</p>
            <p class="mb-2">{{ Str::limit($submission->body, 200) }}</p>
            @if($submission->status === 'rejected')
                <p class="small text-danger mb-0"><strong>Reason:</strong> {{ $submission->rejection_reason }}</p>
            @elseif($submission->announcement)
                <a href="{{ route('announcements.show', $submission->announcement) }}" class="btn btn-sm btn-outline-primary">View published</a>
            @endif
        </div>
    </div>
@endforeach

@if($submissions->isEmpty())
    <div class="card"><div class="ams-empty-state">You have not submitted any announcements yet.</div></div>
@endif

@if($submissions->hasPages())
    <div class="mt-3 ams-pagination">{{ $submissions->links() }}</div>
@endif
@endsection
