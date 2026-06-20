@extends('layouts.admin')

@section('title', 'Event Attendees')

@section('content')
@include('partials.page-back', ['url' => route('admin.events.index'), 'label' => 'Back to Events'])

<div class="mb-4 d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
        <h1 class="h3 mb-1">{{ $event->title }}</h1>
        <p class="mb-2 ams-page-subtitle">
            {{ $event->event_date->format('M d, Y H:i') }}
            @if($event->venue) · {{ $event->venue }} @else · TBA @endif
        </p>
        <div class="d-flex flex-wrap gap-2">
            @if($event->isUpcoming())
                <span class="admin-badge admin-badge--pill admin-badge--status-approved">Upcoming</span>
            @else
                <span class="admin-badge admin-badge--pill admin-badge--neutral">Past</span>
            @endif
            @if($event->isPaid())
                <span class="admin-badge admin-badge--pill admin-badge--event-paid">{{ $event->formattedTicketPrice() }}</span>
            @else
                <span class="admin-badge admin-badge--pill admin-badge--event-free">Free</span>
            @endif
            @if($event->isFull())
                <span class="admin-badge admin-badge--pill admin-badge--status-pending">At capacity</span>
            @endif
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-primary btn-sm">Edit event</a>
        <a href="{{ route('events.show', $event) }}" class="btn btn-secondary btn-sm" target="_blank" rel="noopener">Public page</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="admin-card ams-stat-mini p-3 h-100">
            <div class="stat-label">Registered</div>
            <div class="stat-value">{{ $event->registeredCount() }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="admin-card ams-stat-mini p-3 h-100">
            <div class="stat-label">Capacity</div>
            <div class="stat-value">{{ $event->capacity ?? 'Unlimited' }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="admin-card ams-stat-mini p-3 h-100">
            <div class="stat-label">Spots left</div>
            <div class="stat-value">{{ $event->spotsRemaining() ?? '—' }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="admin-card ams-stat-mini p-3 h-100">
            <div class="stat-label">Created by</div>
            <div class="stat-value admin-event-stat-name">{{ $event->creator->name }}</div>
        </div>
    </div>
</div>

@if($event->description || $event->flyerUrl())
    <div class="admin-card mb-4">
        <div class="card-body p-4">
            <div class="row g-4 align-items-start">
                @if($event->flyerUrl())
                    <div class="col-md-3 col-lg-2">
                        <img src="{{ $event->flyerUrl() }}" alt="" class="portal-event-card__flyer-preview w-100">
                    </div>
                @endif
                <div class="{{ $event->flyerUrl() ? 'col-md-9 col-lg-10' : 'col-12' }}">
                    @if($event->description)
                        <p class="mb-0">{{ $event->description }}</p>
                    @else
                        <p class="mb-0 text-muted">No description provided.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif

<div class="admin-card glass-table-wrap">
    <div class="card-header bg-transparent border-bottom px-4 py-3" style="border-color: rgba(106,103,206,0.1) !important;">
        <h2 class="h5 mb-0">Attendees ({{ $event->activeRegistrations->count() }})</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>Attendee</th>
                    <th>Role</th>
                    @if($event->isPaid())
                        <th>Payment</th>
                    @endif
                    <th>Registered</th>
                </tr>
            </thead>
            <tbody>
                @forelse($event->activeRegistrations as $registration)
                    <tr>
                        <td>
                            <div class="admin-user-cell">
                                @include('partials.avatar-initials', ['user' => $registration->user, 'size' => 'sm'])
                                <div>
                                    <div class="admin-user-cell__name">{{ $registration->user->name }}</div>
                                    <div class="admin-user-cell__email">{{ $registration->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>@include('partials.admin.role-badge', ['role' => $registration->user->role])</td>
                        @if($event->isPaid())
                            <td>
                                @php
                                    $paymentClass = match($registration->payment_status) {
                                        'completed' => 'admin-badge--status-approved',
                                        'pending' => 'admin-badge--status-pending',
                                        'failed' => 'admin-badge--status-rejected',
                                        default => 'admin-badge--neutral',
                                    };
                                    $paymentLabel = $registration->payment_status
                                        ? ucfirst($registration->payment_status)
                                        : 'N/A';
                                @endphp
                                <span class="admin-badge admin-badge--pill {{ $paymentClass }}">{{ $paymentLabel }}</span>
                            </td>
                        @endif
                        <td class="text-nowrap">{{ $registration->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $event->isPaid() ? 4 : 3 }}">
                            <div class="ams-empty-state">
                                No attendees yet. Share the public event page to collect RSVPs.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
