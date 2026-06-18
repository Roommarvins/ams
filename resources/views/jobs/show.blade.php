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
    <div class="d-flex gap-2 align-items-center">
        <span class="badge bg-info text-dark">{{ ucfirst($job->type) }}</span>
        <a href="{{ route('jobs.index') }}" class="btn btn-secondary btn-sm">Back to Opportunities</a>
    </div>
</div>

<div class="card mb-4">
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

@if($job->application_email || $job->application_url || $job->application_instructions || $job->contact_name || $job->contact_phone)
    <div class="card">
        <div class="card-body p-4">
            <h2 class="h5 mb-3">How to Apply</h2>

            @if($job->application_email)
                <p class="mb-2">
                    <strong>Email:</strong>
                    <a href="mailto:{{ $job->application_email }}">{{ $job->application_email }}</a>
                </p>
            @endif

            @if($job->application_url)
                <p class="mb-2">
                    <strong>Apply online:</strong>
                    <a href="{{ $job->application_url }}" target="_blank" rel="noopener noreferrer">{{ $job->application_url }}</a>
                </p>
            @endif

            @if($job->application_instructions)
                <p class="mb-2"><strong>Instructions:</strong></p>
                <div class="mb-3">{!! nl2br(e($job->application_instructions)) !!}</div>
            @endif

            @if($job->contact_name || $job->contact_phone)
                <hr>
                <p class="mb-1 small text-muted">Contact</p>
                @if($job->contact_name)
                    <p class="mb-1">{{ $job->contact_name }}</p>
                @endif
                @if($job->contact_phone)
                    <p class="mb-0">{{ $job->contact_phone }}</p>
                @endif
            @endif
        </div>
    </div>
@endif
@endsection
