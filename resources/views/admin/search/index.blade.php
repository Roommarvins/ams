@extends('layouts.admin')

@section('title', 'Search')

@section('content')
@include('partials.admin.page-header', [
    'title' => 'Search',
    'subtitle' => $q ? 'Results for “'.$q.'”' : 'Search users, alumni, events, and jobs',
])

<form method="GET" action="{{ route('admin.search') }}" class="mb-4 admin-topbar__search" style="max-width: 480px;">
    @include('partials.lucide-icon', ['name' => 'search', 'size' => 18, 'class' => 'admin-topbar__search-icon'])
    <input type="search" name="q" class="admin-topbar__search-input" value="{{ $q }}" placeholder="Search..." autofocus>
</form>

@if($q === '')
    <p class="text-muted">Enter a search term above.</p>
@else
    @if($users->isNotEmpty())
        <h2 class="h5 mb-3">Users</h2>
        <ul class="list-group mb-4">
            @foreach($users as $user)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $user->name }} <span class="text-muted small">{{ $user->email }}</span></span>
                    <span class="badge bg-secondary">{{ $user->role }}</span>
                </li>
            @endforeach
        </ul>
    @endif

    @if($alumniProfiles->isNotEmpty())
        <h2 class="h5 mb-3">Alumni</h2>
        <ul class="list-group mb-4">
            @foreach($alumniProfiles as $alumnus)
                <li class="list-group-item">
                    {{ $alumnus->name }}
                    @if($alumnus->alumniProfile?->company)
                        <span class="text-muted small"> — {{ $alumnus->alumniProfile->company }}</span>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif

    @if($events->isNotEmpty())
        <h2 class="h5 mb-3">Events</h2>
        <ul class="list-group mb-4">
            @foreach($events as $event)
                <li class="list-group-item">
                    <a href="{{ route('admin.events.edit', $event) }}">{{ $event->title }}</a>
                    <span class="text-muted small"> — {{ $event->event_date->format('M d, Y') }}</span>
                </li>
            @endforeach
        </ul>
    @endif

    @if($jobs->isNotEmpty())
        <h2 class="h5 mb-3">Jobs</h2>
        <ul class="list-group mb-4">
            @foreach($jobs as $job)
                <li class="list-group-item">
                    <a href="{{ route('admin.jobs.edit', $job) }}">{{ $job->title }}</a>
                    <span class="text-muted small"> — {{ $job->company }}</span>
                </li>
            @endforeach
        </ul>
    @endif

    @if($users->isEmpty() && $alumniProfiles->isEmpty() && $events->isEmpty() && $jobs->isEmpty())
        <p class="text-muted">No results found.</p>
    @endif
@endif
@endsection
