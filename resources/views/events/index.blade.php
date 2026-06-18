@extends('layouts.ams')

@section('title', 'Events')

@section('content')
@include('partials.portal-page-header', [
    'title' => 'Upcoming Events',
    'subtitle' => 'Discover reunions, workshops, and campus gatherings.',
])
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('events.calendar') }}" class="btn btn-sm portal-btn-outline d-inline-flex align-items-center gap-1">
        @include('partials.lucide-icon', ['name' => 'calendar', 'size' => 16])
        Calendar view
    </a>
</div>

@forelse($events as $event)
    <div class="ams-list-card ">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h2 class="h5 mb-1">
                        <a href="{{ route('events.show', $event) }}" class="text-decoration-none">{{ $event->title }}</a>
                    </h2>
                    <p class="text-muted small mb-2">
                        {{ $event->event_date->format('M d, Y H:i') }}
                        @if($event->venue) · {{ $event->venue }} @endif
                    </p>
                    <p class="mb-0">{{ Str::limit($event->description, 200) }}</p>
                    @if(auth()->user()->isAlumni() || auth()->user()->isStudent())
                        <a href="{{ route('events.show', $event) }}" class="btn btn-outline-primary btn-sm mt-3">View &amp; RSVP</a>
                    @endif
                </div>
                <div class="text-end ms-3">
                    @if(auth()->user()->isAdmin())
                        <span class="badge bg-primary">{{ $event->registeredCount() }} RSVPs</span>
                    @endif
                    @if($event->capacity)
                        <div class="small text-muted mt-1">Capacity: {{ $event->capacity }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="card portal-card">
        @include('partials.portal-empty-state', [
            'icon' => 'calendar',
            'title' => 'No upcoming events',
            'message' => 'Reunions, workshops, and campus gatherings will be listed here.',
            'actionHref' => route('events.calendar'),
            'actionLabel' => 'View calendar',
        ])
    </div>
@endforelse

@if($events->hasPages())
    <div class="mt-3 ams-pagination">{{ $events->links() }}</div>
@endif
@endsection
