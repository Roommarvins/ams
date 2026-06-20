@extends('layouts.ams')

@section('title', $job->title)

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h1 class="h3 mb-1">{{ $job->title }}</h1>
        <p class="mb-0 ams-page-subtitle">
            {{ $job->company }}
            @if($job->location) · {{ $job->location }} @endif
            · Posted by {{ $job->user->name }}
        </p>
    </div>
    <div class="d-flex gap-2 align-items-center flex-wrap">
        <span class="badge bg-info text-dark">{{ $job->typeLabel() }}</span>
        <a href="{{ route('jobs.index') }}" class="btn btn-secondary btn-sm">Back to Opportunities</a>
    </div>
</div>

<div class="admin-card mb-4 overflow-hidden">
    @if($job->flyerUrl())
        <img src="{{ $job->flyerUrl() }}" alt="{{ $job->title }} opportunity photo" class="portal-opportunity-show__flyer w-100">
    @else
        <div class="portal-opportunity-show__flyer-placeholder d-flex align-items-center justify-content-center">
            <img src="{{ $job->placeholderIllustration() }}" alt="" class="portal-opportunity-card__placeholder-art" width="96" height="96">
        </div>
    @endif
</div>

@include('jobs.partials.apply-actions', ['job' => $job])

@if($job->hasApplyAction())
    <p class="small text-muted mt-2 mb-0">
        @if($job->applyViaUrl())
            Opens the application page in a new tab.
        @else
            Opens your email app with a pre-filled message.
        @endif
    </p>
@endif

<div class="card mb-4 mt-4">
    <div class="card-body p-4">
        <h2 class="h6 text-uppercase text-muted mb-3">Description</h2>
        <p class="mb-0">{{ $job->description }}</p>

        @if($job->requirements)
            <hr>
            <h2 class="h6 text-uppercase text-muted mb-3">Requirements</h2>
            <div class="mb-0">{!! nl2br(e($job->requirements)) !!}</div>
        @endif

        @if($job->deadline)
            <hr>
            <p class="mb-0 small text-muted"><strong>Application deadline:</strong> {{ $job->deadline->format('l, M d, Y') }}</p>
        @endif
    </div>
</div>

@if($job->application_instructions || $job->contact_name || $job->application_email || $job->contact_phone)
    <div class="card">
        <div class="card-body p-4">
            <h2 class="h5 mb-3">Application &amp; contact details</h2>

            @if($job->application_instructions)
                <div class="mb-3">{!! nl2br(e($job->application_instructions)) !!}</div>
            @endif

            @if($job->contact_name || $job->application_email || $job->contact_phone)
                <dl class="row mb-0 small">
                    @if($job->contact_name)
                        <dt class="col-sm-3 text-muted">Contact name</dt>
                        <dd class="col-sm-9">{{ $job->contact_name }}</dd>
                    @endif
                    @if($job->application_email)
                        <dt class="col-sm-3 text-muted">Email</dt>
                        <dd class="col-sm-9">{{ $job->application_email }}</dd>
                    @endif
                    @if($job->contact_phone)
                        <dt class="col-sm-3 text-muted">Phone</dt>
                        <dd class="col-sm-9">{{ $job->contact_phone }}</dd>
                    @endif
                </dl>
            @endif
        </div>
    </div>
@endif
@endsection
