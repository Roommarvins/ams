@extends('layouts.admin')

@section('title', 'Manage Events')

@section('content')
@include('partials.admin.page-header', [
    'title' => 'Events',
    'subtitle' => 'Schedule and manage campus events and reunions.',
])
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm">
        New Event
    </a>
</div>

<div class="admin-card glass-table-wrap">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Venue</th>
                    <th>Capacity</th>
                    <th>RSVPs</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $event)
                    <tr>
                        <td class="fw-semibold">{{ $event->title }}</td>
                        <td>{{ $event->event_date->format('M d, Y H:i') }}</td>
                        <td>{{ $event->venue ?? '—' }}</td>
                        <td>{{ $event->capacity ?? 'Unlimited' }}</td>
                        <td><span class="admin-badge admin-badge--pill admin-badge--role-alumni">{{ $event->registeredCount() }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.events.show', $event) }}" class="btn btn-secondary btn-sm">Attendees</a>
                            <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.events.destroy', $event) }}" class="d-inline" onsubmit="return confirm('Delete this event?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted p-4">No events yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($events->hasPages())
        <div class="card-footer ams-pagination">{{ $events->links() }}</div>
    @endif
</div>
@endsection
