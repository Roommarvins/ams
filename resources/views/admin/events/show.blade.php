@extends('layouts.admin')

@section('title', 'Event Attendees')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h1 class="h3 mb-1">{{ $event->title }}</h1>
        <p class="mb-0 ams-page-subtitle">{{ $event->event_date->format('M d, Y H:i') }} · {{ $event->venue ?? 'TBA' }}</p>
    </div>
    <a href="{{ route('admin.events.index') }}" class="btn btn-secondary btn-sm">
        Back to Events
    </a>
</div>

<div class="card admin-card mb-4">
    <div class="card-body p-4">
        <p class="mb-0">{{ $event->description }}</p>
        <hr>
        <div class="row">
            <div class="col-md-4"><strong>Capacity:</strong> {{ $event->capacity ?? 'Unlimited' }}</div>
            <div class="col-md-4"><strong>Registered:</strong> {{ $event->registeredCount() }}</div>
            <div class="col-md-4"><strong>Created by:</strong> {{ $event->creator->name }}</div>
        </div>
    </div>
</div>

<div class="card admin-card">
    <div class="card-header bg-transparent border-bottom px-4 py-3" style="border-color: rgba(106,103,206,0.1) !important;">
        <h2 class="h5 mb-0">Attendees ({{ $event->activeRegistrations->count() }})</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Registered</th>
                </tr>
            </thead>
            <tbody>
                @forelse($event->activeRegistrations as $registration)
                    <tr>
                        <td>{{ $registration->user->name }}</td>
                        <td>{{ $registration->user->email }}</td>
                        <td><span class="badge bg-secondary">{{ ucfirst($registration->user->role) }}</span></td>
                        <td>{{ $registration->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            <div class="ams-empty-state">
                                No attendees yet.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
