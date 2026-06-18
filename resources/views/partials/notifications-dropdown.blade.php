@php
    $unreadCount = auth()->user()->unreadNotifications()->count();
    $recent = auth()->user()->unreadNotifications()->latest()->take(5)->get();
@endphp

<div class="dropdown {{ $wrapperClass ?? '' }}">
    <button
        type="button"
        class="{{ $buttonClass ?? 'admin-topbar__icon-btn' }} dropdown-toggle"
        data-bs-toggle="dropdown"
        aria-expanded="false"
        aria-label="Notifications"
        title="Notifications"
    >
        @include('partials.lucide-icon', ['name' => 'bell', 'size' => 20])
        @if($unreadCount > 0)
            <span class="ams-notif-badge">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
        @endif
    </button>
    <ul class="dropdown-menu dropdown-menu-end ams-notif-menu">
        <li class="dropdown-header d-flex justify-content-between align-items-center">
            <span>Notifications</span>
            @if($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-link btn-sm p-0">Mark all read</button>
                </form>
            @endif
        </li>
        @forelse($recent as $notification)
            <li>
                <form method="POST" action="{{ route('notifications.read', $notification) }}" class="m-0">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="dropdown-item ams-notif-item">
                        <strong class="d-block">{{ $notification->data['title'] ?? 'Notification' }}</strong>
                        <span class="small text-muted">{{ $notification->data['body'] ?? '' }}</span>
                    </button>
                </form>
            </li>
        @empty
            <li><span class="dropdown-item-text small text-muted">No new notifications</span></li>
        @endforelse
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item small" href="{{ route('notifications.index') }}">View all</a></li>
    </ul>
</div>
