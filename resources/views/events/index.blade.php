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
    <div class="admin-card portal-event-card mb-3">
        <div class="card-body p-0">
            <div class="row g-0">
                <div class="col-md-4 col-lg-3">
                    <div class="portal-event-card__media h-100">
                        @if($event->flyerUrl())
                            <img src="{{ $event->flyerUrl() }}" alt="" class="portal-event-card__flyer">
                        @else
                            <div class="portal-event-card__flyer-placeholder d-flex align-items-center justify-content-center h-100">
                                <img src="{{ $event->placeholderIllustration() }}" alt="" class="portal-event-card__placeholder-art" width="72" height="72">
                            </div>
                        @endif
                        <div class="portal-event-card__date-badge">
                            <span class="portal-event-card__date-day">{{ $event->event_date->format('d') }}</span>
                            <span class="portal-event-card__date-month">{{ $event->event_date->format('M') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-8 col-lg-9">
                    <div class="p-4">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            @if($event->isPaid())
                                <span class="badge portal-badge-paid">{{ $event->formattedTicketPrice() }}</span>
                            @else
                                <span class="badge portal-badge-free">Free</span>
                            @endif
                            @if(auth()->user()->isAdmin())
                                <span class="badge portal-badge-soft">{{ $event->registeredCount() }} RSVPs</span>
                            @endif
                        </div>
                        <h2 class="h5 mb-1">
                            <a href="{{ route('events.show', $event) }}" class="text-decoration-none">{{ $event->title }}</a>
                        </h2>
                        <p class="text-muted small mb-2">
                            {{ $event->event_date->format('M d, Y H:i') }}
                            @if($event->venue) · {{ $event->venue }} @endif
                        </p>
                        <p class="mb-3 portal-event-card__excerpt">{{ Str::limit($event->description, 200) }}</p>
                        @if(auth()->user()->isAlumni() || auth()->user()->isStudent())
                            <a href="{{ route('events.show', $event) }}" class="btn btn-sm portal-btn-outline">
                                {{ $event->isPaid() ? 'View & buy ticket' : 'View & RSVP' }}
                            </a>
                        @endif
                        @if($event->capacity)
                            <span class="small text-muted ms-2">Capacity: {{ $event->capacity }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="admin-card portal-card">
        <div class="card-body p-4">
            @include('partials.portal-empty-state', [
                'icon' => 'calendar',
                'title' => 'No upcoming events',
                'message' => 'Reunions, workshops, and campus gatherings will be listed here.',
                'actionHref' => route('events.calendar'),
                'actionLabel' => 'View calendar',
            ])
        </div>
    </div>
@endforelse

@if($events->hasPages())
    <div class="mt-3 ams-pagination">{{ $events->links() }}</div>
@endif
@endsection
