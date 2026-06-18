@extends('layouts.ams')

@section('title', 'Jobs & Internship Opportunities')

@section('content')
@include('partials.portal-page-header', [
    'title' => 'Jobs & Internship Opportunities',
    'subtitle' => 'Browse jobs and internship opportunities shared by HTU alumni.',
])
<div class="d-flex justify-content-end mb-3">
    @if(auth()->user()->isAlumni())
        <a href="{{ route('alumni.jobs.create') }}" class="btn btn-sm portal-btn-primary">
            Post an Opportunity
        </a>
    @endif
</div>

<div class="card mb-4">
    <div class="card-body p-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Type</label>
                <select name="type" class="form-select">
                    <option value="">All types</option>
                    <option value="job" @selected(($filters['type'] ?? '') === 'job')>Job</option>
                    <option value="internship" @selected(($filters['type'] ?? '') === 'internship')>Internship</option>
                    <option value="volunteer" @selected(($filters['type'] ?? '') === 'volunteer')>Volunteer</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
            </div>
        </form>
    </div>
</div>

@forelse($jobs as $job)
    <div class="ams-list-card ">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h2 class="h5 mb-1">
                        <a href="{{ route('jobs.show', $job) }}" class="text-decoration-none">{{ $job->title }}</a>
                    </h2>
                    <p class="text-muted small mb-2">
                        {{ $job->company }}
                        @if($job->location) · {{ $job->location }} @endif
                        · Posted by {{ $job->user->name }}
                    </p>
                    <p class="mb-2">{{ Str::limit($job->description, 350) }}</p>
                    @if($job->deadline)
                        <p class="small text-muted mb-0">Deadline: {{ $job->deadline->format('M d, Y') }}</p>
                    @endif
                </div>
                <div class="text-end ms-3">
                    <span class="badge bg-info text-dark mb-2">{{ ucfirst($job->type) }}</span>
                    <div>
                        <a href="{{ route('jobs.show', $job) }}" class="btn btn-outline-primary btn-sm">View details</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="card portal-card">
        @include('partials.portal-empty-state', [
            'icon' => 'briefcase',
            'title' => 'No opportunities posted',
            'message' => 'Jobs and internships shared by alumni will appear here.',
            'actionHref' => auth()->user()->isAlumni() ? route('alumni.jobs.create') : null,
            'actionLabel' => auth()->user()->isAlumni() ? 'Post an opportunity' : null,
        ])
    </div>
@endforelse

@if($jobs->hasPages())
    <div class="mt-3 ams-pagination">{{ $jobs->links() }}</div>
@endif
@endsection
