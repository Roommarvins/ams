@extends('layouts.ams')

@section('title', 'Notifications')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h3 mb-1">Notifications</h1>
        <p class="mb-0 ams-page-subtitle">Updates about your account and activity.</p>
    </div>
    @if($notifications->whereNull('read_at')->count() > 0)
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-outline-secondary btn-sm">Mark all read</button>
        </form>
    @endif
</div>

<div class="card">
    <div class="list-group list-group-flush">
        @forelse($notifications as $notification)
            <form method="POST" action="{{ route('notifications.read', $notification) }}" class="list-group-item list-group-item-action {{ $notification->read_at ? '' : 'fw-semibold' }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-link text-start text-decoration-none p-0 w-100">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $notification->data['title'] ?? 'Notification' }}</strong>
                        <span class="small text-muted">{{ $notification->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="small text-muted">{{ $notification->data['body'] ?? '' }}</div>
                </button>
            </form>
        @empty
            <div class="ams-empty-state">No notifications yet.</div>
        @endforelse
    </div>
</div>

@if($notifications->hasPages())
    <div class="mt-3 ams-pagination">{{ $notifications->links() }}</div>
@endif
@endsection
