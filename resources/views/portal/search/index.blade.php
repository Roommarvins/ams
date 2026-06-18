@extends('layouts.ams')

@section('title', 'Search')

@section('content')
@include('partials.portal-page-header', [
    'title' => 'Search',
    'subtitle' => $q ? 'Results for “'.$q.'”' : 'Find announcements, events, and opportunities',
])

<form method="GET" action="{{ route('portal.search') }}" class="portal-topbar__search portal-search-form mb-4" role="search">
    <label class="visually-hidden" for="portalSearchPageInput">Search portal</label>
    @include('partials.lucide-icon', ['name' => 'search', 'size' => 18, 'class' => 'portal-topbar__search-icon'])
    <input
        type="search"
        name="q"
        id="portalSearchPageInput"
        class="portal-topbar__search-input"
        value="{{ $q }}"
        placeholder="Search announcements, events, jobs..."
        autofocus
    >
</form>

@if($q === '')
    @include('partials.portal-empty-state', [
        'icon' => 'search',
        'title' => 'Search the portal',
        'message' => 'Enter a keyword to find announcements, events, and job opportunities.',
    ])
@else
    @if($announcements->isNotEmpty())
        <div class="portal-card card mb-4">
            <div class="card-header portal-card-header">
                <h2 class="h6 mb-0">Announcements</h2>
            </div>
            <ul class="list-group list-group-flush">
                @foreach($announcements as $announcement)
                    <li class="list-group-item">
                        <a href="{{ route('announcements.show', $announcement) }}" class="portal-link">{{ $announcement->title }}</a>
                        @if($announcement->published_at)
                            <span class="text-muted small"> — {{ $announcement->published_at->format('M d, Y') }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($events->isNotEmpty())
        <div class="portal-card card mb-4">
            <div class="card-header portal-card-header">
                <h2 class="h6 mb-0">Events</h2>
            </div>
            <ul class="list-group list-group-flush">
                @foreach($events as $event)
                    <li class="list-group-item">
                        <a href="{{ route('events.show', $event) }}" class="portal-link">{{ $event->title }}</a>
                        <span class="text-muted small"> — {{ $event->event_date->format('M d, Y') }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($jobs->isNotEmpty())
        <div class="portal-card card mb-4">
            <div class="card-header portal-card-header">
                <h2 class="h6 mb-0">Opportunities</h2>
            </div>
            <ul class="list-group list-group-flush">
                @foreach($jobs as $job)
                    <li class="list-group-item">
                        <a href="{{ route('jobs.show', $job) }}" class="portal-link">{{ $job->title }}</a>
                        <span class="text-muted small"> — {{ $job->company }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($announcements->isEmpty() && $events->isEmpty() && $jobs->isEmpty())
        @include('partials.portal-empty-state', [
            'icon' => 'search-x',
            'title' => 'No results found',
            'message' => 'Try different keywords or browse Discover from the top navigation.',
        ])
    @endif
@endif
@endsection
