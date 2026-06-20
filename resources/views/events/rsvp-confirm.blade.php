@extends('layouts.ams')

@section('title', 'Confirm RSVP')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h1 class="h3 mb-1">Confirm your attendance</h1>
        <p class="mb-0 ams-page-subtitle">
            @if($event->isPaid())
                Review details and proceed to secure payment.
            @else
                Are you sure you want to attend this event?
            @endif
        </p>
    </div>
    <a href="{{ route('events.show', $event) }}" class="btn btn-sm portal-btn-outline">Go back</a>
</div>

<div class="admin-card mb-4">
    <div class="card-body p-4">
        <h2 class="h5 mb-3">{{ $event->title }}</h2>
        <dl class="row mb-0">
            <dt class="col-sm-3">Date &amp; time</dt>
            <dd class="col-sm-9">{{ $event->event_date->format('l, M d, Y \a\t H:i') }}</dd>
            @if($event->venue)
                <dt class="col-sm-3">Venue</dt>
                <dd class="col-sm-9">{{ $event->venue }}</dd>
            @endif
            <dt class="col-sm-3">Ticket</dt>
            <dd class="col-sm-9">
                @if($event->isPaid())
                    {{ $event->formattedTicketPrice() }}
                @else
                    Free
                @endif
            </dd>
            <dt class="col-sm-3">Capacity</dt>
            <dd class="col-sm-9">
                {{ $event->capacity ?? 'Unlimited' }}
                @if($event->capacity && auth()->user()->isAdmin())
                    ({{ $event->registeredCount() }} registered)
                @endif
            </dd>
        </dl>
    </div>
</div>

<div class="admin-card mb-4">
    <div class="card-body p-4">
        <h2 class="h6 mb-3">Your details</h2>
        <dl class="row mb-0">
            <dt class="col-sm-3">Name</dt>
            <dd class="col-sm-9">{{ $user->name }}</dd>
            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $user->email }}</dd>
            @if($phone)
                <dt class="col-sm-3">Phone</dt>
                <dd class="col-sm-9">{{ $phone }}</dd>
            @endif
        </dl>
    </div>
</div>

@if($errors->has('paystack'))
    <div class="alert alert-danger">{{ $errors->first('paystack') }}</div>
@endif

<div class="d-flex gap-2 flex-wrap">
    @if($event->isPaid())
        <form method="POST" action="{{ route('events.paystack.initialize', $event) }}">
            @csrf
            <button type="submit" class="btn portal-btn-primary">Proceed to Paystack</button>
        </form>
    @else
        <form method="POST" action="{{ route('events.rsvp', $event) }}">
            @csrf
            <button type="submit" class="btn portal-btn-primary">Yes, I'll attend</button>
        </form>
    @endif
    <a href="{{ route('events.show', $event) }}" class="btn portal-btn-outline">Go back</a>
</div>
@endsection
