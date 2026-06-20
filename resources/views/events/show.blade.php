@extends('layouts.ams')

@section('title', $event->title)

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
        <h1 class="h3 mb-1 portal-page-title">{{ $event->title }}</h1>
        <p class="mb-0 ams-page-subtitle">
            {{ $event->event_date->format('l, M d, Y \a\t H:i') }}
            @if($event->venue) · {{ $event->venue }} @endif
        </p>
    </div>
    <a href="{{ route('events.index') }}" class="btn btn-sm portal-btn-outline">Back to Events</a>
</div>

<div class="admin-card mb-4 overflow-hidden">
        @if($event->flyerUrl())
        <img src="{{ $event->flyerUrl() }}" alt="{{ $event->title }} event photo" class="portal-event-show__flyer w-100">
    @endif
    <div class="card-body p-4">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            @if($event->isPaid())
                <span class="badge portal-badge-paid">{{ $event->formattedTicketPrice() }}</span>
            @else
                <span class="badge portal-badge-free">Free event</span>
            @endif
            <span class="badge portal-badge-soft">{{ $event->event_date->format('M d, Y') }}</span>
        </div>
        <p class="mb-4">{{ $event->description }}</p>
        <div class="row g-3 small">
            <div class="col-md-4"><strong>Capacity:</strong> {{ $event->capacity ?? 'Unlimited' }}</div>
            @if(auth()->user()->isAdmin())
                <div class="col-md-4"><strong>Registered:</strong> {{ $event->registeredCount() }}</div>
            @endif
            <div class="col-md-4"><strong>Organizer:</strong> {{ $event->creator->name }}</div>
        </div>
    </div>
</div>

@if(auth()->user()->isAlumni() || auth()->user()->isStudent())
    <div class="admin-card">
        <div class="card-body p-4">
            @if($registration)
                <p class="text-success mb-0 d-inline-flex align-items-center gap-2">
                    @include('partials.lucide-icon', ['name' => 'check-circle', 'size' => 18])
                    You are registered for this event.
                </p>
            @elseif($event->isFull())
                <div class="ams-empty-state py-3">
                    This event is at full capacity.
                </div>
            @elseif($event->isPaid())
                <p class="mb-3">Ticket price: <strong>{{ $event->formattedTicketPrice() }}</strong></p>
                <a href="{{ route('events.rsvp.confirm', $event) }}" class="btn portal-btn-primary">Buy ticket &amp; RSVP</a>
            @else
                <a href="{{ route('events.rsvp.confirm', $event) }}" class="btn portal-btn-primary">RSVP for this Event</a>
            @endif
        </div>
    </div>
@endif
@endsection
