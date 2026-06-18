@extends('layouts.ams')

@section('title', $event->title)

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h1 class="h3 mb-1">{{ $event->title }}</h1>
        <p class="mb-0 ams-page-subtitle">
            {{ $event->event_date->format('l, M d, Y \a\t H:i') }}
            @if($event->venue) · {{ $event->venue }} @endif
        </p>
    </div>
    <a href="{{ route('events.index') }}" class="btn btn-secondary btn-sm">
        Back to Events
    </a>
</div>

<div class="card mb-4">
    <div class="card-body p-4">
        <p>{{ $event->description }}</p>
        <hr>
        <div class="row">
            <div class="col-md-4"><strong>Capacity:</strong> {{ $event->capacity ?? 'Unlimited' }}</div>
            @if(auth()->user()->isAdmin())
                <div class="col-md-4"><strong>Registered:</strong> {{ $event->registeredCount() }}</div>
            @endif
            <div class="col-md-4"><strong>Organizer:</strong> {{ $event->creator->name }}</div>
        </div>
    </div>
</div>

@if(auth()->user()->isAlumni() || auth()->user()->isStudent())
    <div class="card">
        <div class="card-body p-4">
            @if($registration)
                <p class="text-success mb-0">You are registered for this event.</p>
            @elseif($event->isFull())
                <div class="ams-empty-state py-3">
                    This event is at full capacity.
                </div>
            @else
                <a href="{{ route('events.rsvp.confirm', $event) }}" class="btn btn-primary">RSVP for this Event</a>
            @endif
        </div>
    </div>
@endif
@endsection
