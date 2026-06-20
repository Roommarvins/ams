@extends('layouts.admin')

@section('title', 'Manage Events')

@section('content')
@include('partials.admin.page-header', [
    'title' => 'Events',
    'subtitle' => 'Schedule and manage campus events and reunions.',
])

<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm">New Event</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="admin-card ams-stat-mini p-3">
            <div class="stat-label">Total Events</div>
            <div class="stat-value">{{ number_format($totalEvents) }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="admin-card ams-stat-mini p-3">
            <div class="stat-label">Upcoming</div>
            <div class="stat-value">{{ number_format($upcomingCount) }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="admin-card ams-stat-mini p-3">
            <div class="stat-label">Total RSVPs</div>
            <div class="stat-value">{{ number_format($totalRsvps) }}</div>
        </div>
    </div>
</div>

<div class="admin-card mb-4">
    <div class="card-body p-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="search" class="form-label">Search</label>
                <input type="search" name="search" id="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="Title, venue, or description">
            </div>
            <div class="col-md-3">
                <label for="timing" class="form-label">Timing</label>
                <select name="timing" id="timing" class="form-select">
                    <option value="">All events</option>
                    <option value="upcoming" @selected(($filters['timing'] ?? '') === 'upcoming')>Upcoming</option>
                    <option value="past" @selected(($filters['timing'] ?? '') === 'past')>Past</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="ticket" class="form-label">Ticket type</label>
                <select name="ticket" id="ticket" class="form-select">
                    <option value="">All types</option>
                    <option value="free" @selected(($filters['ticket'] ?? '') === 'free')>Free</option>
                    <option value="paid" @selected(($filters['ticket'] ?? '') === 'paid')>Paid</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('admin.events.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="admin-card glass-table-wrap">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Venue</th>
                    <th>Ticket</th>
                    <th>RSVPs</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $event)
                    @php
                        $rsvpCount = $event->registeredCount();
                        $fillPercent = $event->capacityFillPercent();
                    @endphp
                    <tr>
                        <td>
                            <div class="admin-event-cell">
                                <div class="admin-event-cell__title">{{ $event->title }}</div>
                                @if($event->description)
                                    <div class="admin-event-cell__meta">{{ Str::limit($event->description, 72) }}</div>
                                @endif
                                <div class="d-flex flex-wrap gap-1 mt-1">
                                    @if($event->isUpcoming())
                                        <span class="admin-badge admin-badge--pill admin-badge--status-approved">Upcoming</span>
                                    @else
                                        <span class="admin-badge admin-badge--pill admin-badge--neutral">Past</span>
                                    @endif
                                    @if($event->isFull())
                                        <span class="admin-badge admin-badge--pill admin-badge--status-pending">Full</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="text-nowrap">
                            <div>{{ $event->event_date->format('M d, Y') }}</div>
                            <div class="small text-muted">{{ $event->event_date->format('H:i') }}</div>
                        </td>
                        <td>{{ $event->venue ?? '—' }}</td>
                        <td>
                            @if($event->isPaid())
                                <span class="admin-badge admin-badge--pill admin-badge--event-paid">{{ $event->formattedTicketPrice() }}</span>
                            @else
                                <span class="admin-badge admin-badge--pill admin-badge--event-free">Free</span>
                            @endif
                        </td>
                        <td>
                            <div class="admin-event-rsvp">
                                <span class="admin-badge admin-badge--pill admin-badge--role-alumni">{{ $rsvpCount }}</span>
                                @if($event->capacity)
                                    <span class="small text-muted">/ {{ $event->capacity }}</span>
                                    <div class="admin-event-capacity mt-1" aria-hidden="true">
                                        <div class="admin-event-capacity__bar" style="width: {{ $fillPercent }}%"></div>
                                    </div>
                                @else
                                    <span class="small text-muted">registered</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.events.show', $event) }}" class="btn btn-sm btn-outline-secondary">Attendees</a>
                            <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.events.destroy', $event) }}" class="d-inline" onsubmit="return confirm('Delete {{ addslashes($event->title) }}? This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="ams-empty-state">
                                @if(!empty(array_filter($filters ?? [])))
                                    No events match your filters.
                                @else
                                    No events yet.
                                    <div class="mt-2">
                                        <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm">Create your first event</a>
                                    </div>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($events->hasPages())
        <div class="card-footer ams-pagination">{{ $events->links() }}</div>
    @endif
</div>
@endsection
