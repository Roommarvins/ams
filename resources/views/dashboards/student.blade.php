@extends('layouts.ams')

@section('title', 'Student Dashboard')

@section('content')
@php $user = auth()->user(); @endphp

@include('partials.admin.greeting', ['subtitle' => 'Welcome back to the HTU student community.'])

@if(($stats['unread_messages'] ?? 0) > 0)
    <div class="portal-unread-banner mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                @include('partials.lucide-icon', ['name' => 'message-circle', 'size' => 20])
                <span>You have <strong>{{ $stats['unread_messages'] }}</strong> unread {{ Str::plural('message', $stats['unread_messages']) }}.</span>
            </div>
            <a href="{{ route('chat.index') }}" class="btn btn-sm portal-btn-primary">View chat</a>
        </div>
    </div>
@endif

<div class="admin-kpi-strip row g-3 mb-4">
    @include('partials.admin-kpi', ['label' => 'Announcements', 'value' => $stats['announcements'], 'icon' => 'megaphone', 'href' => route('announcements.index')])
    @include('partials.admin-kpi', ['label' => 'Upcoming Events', 'value' => $stats['events'], 'icon' => 'calendar', 'href' => route('events.index')])
    @include('partials.admin-kpi', [
        'label' => 'Mentorship Requests',
        'value' => $stats['mentorship_requests'],
        'subtitle' => $stats['mentorship_pending'] > 0 ? $stats['mentorship_pending'] . ' pending' : null,
        'icon' => 'handshake',
        'highlight' => $stats['mentorship_pending'] > 0,
        'href' => route('student.mentorship.index'),
    ])
    @include('partials.admin-kpi', ['label' => 'My Groups', 'value' => $stats['my_groups'], 'icon' => 'users-round', 'href' => route('student.mentorship-groups.index')])
    @include('partials.admin-kpi', [
        'label' => 'Unread Messages',
        'value' => $stats['unread_messages'] ?? 0,
        'icon' => 'message-circle',
        'highlight' => ($stats['unread_messages'] ?? 0) > 0,
        'href' => route('chat.index'),
    ])
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="admin-card h-100">
            <div class="card-header d-flex align-items-center">
                @include('partials.lucide-icon', ['name' => 'link', 'size' => 18, 'class' => 'me-1'])
                <h2 class="h5 mb-0">Quick Links</h2>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <div class="portal-section-label">Discover</div>
                    <div class="row g-2 portal-quick-links">
                        <div class="col-12 col-sm-6">
                            @include('partials.portal-quick-link', ['href' => route('announcements.index'), 'icon' => 'megaphone', 'label' => 'Announcements'])
                        </div>
                        <div class="col-12 col-sm-6">
                            @include('partials.portal-quick-link', ['href' => route('events.index'), 'icon' => 'calendar', 'label' => 'Events'])
                        </div>
                        <div class="col-12 col-sm-6">
                            @include('partials.portal-quick-link', ['href' => route('jobs.index'), 'icon' => 'briefcase', 'label' => 'Opportunities'])
                        </div>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="portal-section-label">Mentorship</div>
                    <div class="row g-2 portal-quick-links">
                        <div class="col-12 col-sm-6">
                            @include('partials.portal-quick-link', ['href' => route('student.mentorship.index'), 'icon' => 'handshake', 'label' => 'Request Mentorship'])
                        </div>
                        <div class="col-12 col-sm-6">
                            @include('partials.portal-quick-link', [
                                'href' => route('chat.index'),
                                'icon' => 'message-circle',
                                'label' => 'Chat',
                                'badge' => ($stats['unread_messages'] ?? 0) > 0 ? $stats['unread_messages'] : null,
                            ])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="admin-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0 d-inline-flex align-items-center">@include('partials.lucide-icon', ['name' => 'megaphone', 'size' => 18, 'class' => 'me-1'])Latest Announcements</h2>
                <a href="{{ route('announcements.index') }}" class="small portal-link">View all</a>
            </div>
            <div class="card-body">
                @forelse($latestAnnouncements as $announcement)
                    <div class="portal-feed-item">
                        <div class="fw-semibold">{{ $announcement->title }}</div>
                        <div class="small text-muted">{{ $announcement->published_at->format('M d, Y') }}</div>
                        <div class="small">{{ Str::limit($announcement->body, 100) }}</div>
                    </div>
                @empty
                    @include('partials.portal-empty-state', [
                        'icon' => 'megaphone',
                        'title' => 'No announcements yet',
                        'message' => 'Campus news and updates will appear here when published.',
                        'actionHref' => route('announcements.index'),
                        'actionLabel' => 'Browse announcements',
                    ])
                @endforelse
            </div>
        </div>
    </div>
</div>

@if($myGroups->isNotEmpty())
<div class="admin-card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h2 class="h5 mb-0 d-inline-flex align-items-center">@include('partials.lucide-icon', ['name' => 'users-round', 'size' => 18, 'class' => 'me-1'])My Mentorship Groups</h2>
        <a href="{{ route('student.mentorship-groups.index') }}" class="small portal-link">View all</a>
    </div>
    <div class="list-group list-group-flush">
        @foreach($myGroups as $group)
            <div class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <div class="fw-semibold">{{ $group->title }}</div>
                    <div class="small text-muted">Mentor: {{ $group->mentor?->name ?? 'Pending' }}</div>
                </div>
                @if($group->conversation)
                    <a href="{{ route('chat.show', $group->conversation) }}" class="btn btn-sm portal-btn-outline">Open chat</a>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection
