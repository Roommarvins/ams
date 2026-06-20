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

<div class="admin-card portal-filter-panel mb-4">
    <div class="card-body p-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold portal-filter-label">Type</label>
                <select name="type" class="form-select portal-filter-control">
                    <option value="">All types</option>
                    <option value="job" @selected(($filters['type'] ?? '') === 'job')>Job</option>
                    <option value="internship" @selected(($filters['type'] ?? '') === 'internship')>Internship</option>
                    <option value="volunteer" @selected(($filters['type'] ?? '') === 'volunteer')>Volunteer</option>
                    <option value="nss" @selected(($filters['type'] ?? '') === 'nss')>NSS</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-sm portal-btn-outline">Filter</button>
                <a href="{{ route('jobs.index') }}" class="btn btn-sm portal-btn-outline">Clear</a>
            </div>
        </form>
    </div>
</div>

@forelse($jobs as $job)
    @php
        $isRecommended = auth()->user()->isStudent()
            && $job->isRecommendedFor($studentDepartment ?? null, $studentProgram ?? null);
    @endphp
    <div class="admin-card portal-opportunity-card mb-3">
        <div class="card-body p-0">
            <div class="row g-0">
                <div class="col-md-4 col-lg-3">
                    <div class="portal-opportunity-card__media h-100">
                        @if($job->flyerUrl())
                            <img src="{{ $job->flyerUrl() }}" alt="" class="portal-opportunity-card__flyer">
                        @else
                            <div class="portal-opportunity-card__flyer-placeholder d-flex align-items-center justify-content-center h-100">
                                <img src="{{ $job->placeholderIllustration() }}" alt="" class="portal-opportunity-card__placeholder-art" width="72" height="72">
                            </div>
                        @endif
                        <div class="portal-opportunity-card__type-badge">
                            <span class="badge portal-badge-type">{{ $job->typeLabel() }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-8 col-lg-9">
                    <div class="p-4 d-flex flex-column h-100">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <h2 class="h5 mb-0">
                    <a href="{{ route('jobs.show', $job) }}" class="text-decoration-none">{{ $job->title }}</a>
                </h2>
                @if($isRecommended)
                    <span class="badge portal-badge-recommended">Recommended</span>
                @endif
            </div>
            <p class="text-muted small mb-2">
                {{ $job->company }}
                @if($job->location) · {{ $job->location }} @endif
                · Posted by {{ $job->user->name }}
            </p>
            @if($job->target_department || $job->target_program)
                <div class="d-flex flex-wrap gap-1 mb-2">
                    @if($job->target_department)
                        <span class="badge portal-badge-soft">{{ $job->target_department }}</span>
                    @endif
                    @if($job->target_program)
                        <span class="badge portal-badge-soft">{{ $job->target_program }}</span>
                    @endif
                </div>
            @endif
            <p class="mb-2 portal-opportunity-card__excerpt">{{ Str::limit($job->description, 350) }}</p>
            @if($job->deadline)
                <p class="small text-muted mb-0">Deadline: {{ $job->deadline->format('M d, Y') }}</p>
            @endif

            <div class="portal-opportunity-card__footer d-flex align-items-center justify-content-end gap-2 border-top pt-3 mt-3 flex-wrap">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @include('jobs.partials.apply-actions', ['job' => $job, 'compact' => true])
                    <a href="{{ route('jobs.show', $job) }}" class="btn btn-sm portal-btn-outline">View details</a>
                </div>
            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="admin-card portal-card">
        <div class="card-body p-4">
            @include('partials.portal-empty-state', [
                'illustration' => 'images/illustrations/empty-search.svg',
                'title' => 'No opportunities posted',
                'message' => 'Jobs and internships shared by alumni will appear here.',
                'actionHref' => auth()->user()->isAlumni() ? route('alumni.jobs.create') : null,
                'actionLabel' => auth()->user()->isAlumni() ? 'Post an opportunity' : null,
            ])
        </div>
    </div>
@endforelse

@if($jobs->hasPages())
    <div class="mt-3 ams-pagination">{{ $jobs->links() }}</div>
@endif
@endsection
