@extends('layouts.ams')

@section('title', 'Alumni Dashboard')

@section('content')
@php $user = auth()->user(); @endphp

<div class="portal-dashboard-hero mb-4">
    <div class="portal-dashboard-hero__content">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                @include('partials.portal-greeting', ['as' => 'lead', 'hero' => true])
                <p class="portal-dashboard-hero__subtitle mb-0">Welcome back to the HTU alumni community.</p>
            </div>
            <a href="{{ route('alumni.profile.edit') }}" class="portal-dashboard-hero__avatar-link" title="Edit profile">
                @if($user->avatarUrl())
                    <img src="{{ $user->avatarUrl() }}" alt="" class="portal-dashboard-hero__avatar ams-avatar-photo" width="56" height="56">
                @else
                    @include('partials.avatar-initials', ['user' => $user, 'size' => 'lg'])
                @endif
            </a>
        </div>
    </div>
</div>

@if($stats['unread_messages'] > 0)
    <div class="portal-unread-banner mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                @include('partials.lucide-icon', ['name' => 'message-circle', 'size' => 20])
                <span>You have <strong>{{ $stats['unread_messages'] }}</strong> unread {{ Str::plural('message', $stats['unread_messages']) }}.</span>
            </div>
            <a href="{{ route('conversations.index') }}" class="btn btn-sm portal-btn-primary">View messages</a>
        </div>
    </div>
@endif

<div class="row g-3 mb-4">
    @include('partials.stat-card', ['label' => 'Announcements', 'value' => $stats['announcements'], 'cols' => 4, 'icon' => 'megaphone', 'accent' => 'navy'])
    @include('partials.stat-card', ['label' => 'Upcoming Events', 'value' => $stats['events'], 'cols' => 4, 'icon' => 'calendar', 'accent' => 'navy'])
    @include('partials.stat-card', ['label' => 'Active Jobs', 'value' => $stats['jobs'], 'cols' => 4, 'icon' => 'briefcase', 'accent' => 'navy'])
    @include('partials.stat-card', ['label' => 'Pending Mentorship', 'value' => $stats['mentorship_pending'], 'cols' => 6, 'icon' => 'handshake', 'accent' => 'navy'])
    @include('partials.stat-card', ['label' => 'Active Groups', 'value' => $stats['active_groups'], 'cols' => 6, 'icon' => 'users-round', 'accent' => 'navy'])
    @include('partials.stat-card', [
        'label' => 'Unread Messages',
        'value' => $stats['unread_messages'],
        'cols' => 6,
        'icon' => 'message-circle',
        'accent' => 'red',
    ])
    @include('partials.stat-card', [
        'label' => 'My Donations',
        'value' => 'GHS ' . number_format($stats['donations_total'], 2),
        'cols' => 6,
        'icon' => 'heart-handshake',
        'accent' => 'navy',
    ])
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card portal-card h-100">
            <div class="card-header portal-card-header">
                <h2 class="h5 mb-0">Quick Links</h2>
            </div>
            <div class="card-body">
                <div class="row g-3 portal-quick-links">
                    <div class="col-12 col-md-6">
                        @include('partials.portal-quick-link', ['href' => route('alumni.profile.edit'), 'icon' => 'user', 'label' => 'Edit Profile'])
                    </div>
                    <div class="col-12 col-md-6">
                        @include('partials.portal-quick-link', ['href' => route('announcements.index'), 'icon' => 'megaphone', 'label' => 'Announcements'])
                    </div>
                    <div class="col-12 col-md-6">
                        @include('partials.portal-quick-link', ['href' => route('events.index'), 'icon' => 'calendar', 'label' => 'Events'])
                    </div>
                    <div class="col-12 col-md-6">
                        @include('partials.portal-quick-link', ['href' => route('jobs.index'), 'icon' => 'briefcase', 'label' => 'Opportunities'])
                    </div>
                    <div class="col-12 col-md-6">
                        @include('partials.portal-quick-link', ['href' => route('alumni.jobs.create'), 'icon' => 'plus-circle', 'label' => 'Post Opportunity'])
                    </div>
                    <div class="col-12 col-md-6">
                        @include('partials.portal-quick-link', [
                            'href' => route('alumni.mentorship.index'),
                            'icon' => 'handshake',
                            'label' => 'Mentorship',
                            'badge' => $stats['mentorship_pending'] > 0 ? $stats['mentorship_pending'] : null,
                        ])
                    </div>
                    <div class="col-12 col-md-6">
                        @include('partials.portal-quick-link', ['href' => route('alumni.mentorship-groups.index'), 'icon' => 'users-round', 'label' => 'Groups'])
                    </div>
                    <div class="col-12 col-md-6">
                        @include('partials.portal-quick-link', ['href' => route('alumni.network.index'), 'icon' => 'network', 'label' => 'Network'])
                    </div>
                    <div class="col-12 col-md-6">
                        @include('partials.portal-quick-link', [
                            'href' => route('conversations.index'),
                            'icon' => 'message-circle',
                            'label' => 'Messages',
                            'badge' => $stats['unread_messages'] > 0 ? $stats['unread_messages'] : null,
                        ])
                    </div>
                    <div class="col-12 col-md-6">
                        @include('partials.portal-quick-link', ['href' => route('alumni.donations.create'), 'icon' => 'heart-handshake', 'label' => 'Donate'])
                    </div>
                    <div class="col-12 col-md-6">
                        @include('partials.portal-quick-link', ['href' => route('alumni.announcement-submissions.index'), 'icon' => 'send', 'label' => 'Submit News'])
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card portal-card h-100">
            <div class="card-header portal-card-header d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">Latest Announcements</h2>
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
                        'message' => 'Campus news and alumni updates will appear here when published.',
                        'actionHref' => route('announcements.index'),
                        'actionLabel' => 'Browse announcements',
                    ])
                @endforelse
            </div>
        </div>
    </div>
</div>

@if($activeGroups->isNotEmpty())
<div class="card portal-card mt-4">
    <div class="card-header portal-card-header d-flex justify-content-between align-items-center">
        <h2 class="h5 mb-0">Active mentorship groups</h2>
        <a href="{{ route('alumni.mentorship-groups.index') }}" class="small portal-link">View all</a>
    </div>
    <div class="list-group list-group-flush">
        @foreach($activeGroups as $group)
            <div class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <div class="fw-semibold">{{ $group->title }}</div>
                    <div class="small text-muted">{{ $group->members_count }} students</div>
                </div>
                @if($group->conversation)
                    <a href="{{ route('conversations.show', $group->conversation) }}" class="btn btn-sm portal-btn-outline">Open chat</a>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endif

@if($suggestions->isNotEmpty())
<div class="card portal-card mt-4">
    <div class="card-header portal-card-header d-flex justify-content-between align-items-center">
        <h2 class="h5 mb-0">People you may know</h2>
        <a href="{{ route('alumni.network.index') }}" class="small portal-link">View network</a>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @foreach($suggestions as $suggestion)
                @php $alumnus = $suggestion['user']; @endphp
                <div class="col-md-6">
                    <div class="portal-suggestion-card d-flex justify-content-between align-items-start gap-2 h-100">
                        <div>
                            <div class="fw-semibold">{{ $alumnus->name }}</div>
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                @foreach($suggestion['reasons'] as $reason)
                                    <span class="badge portal-badge-soft">{{ $reason }}</span>
                                @endforeach
                            </div>
                        </div>
                        <form method="POST" action="{{ route('alumni.network.message', $alumnus) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm portal-btn-primary">Message</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif
@endsection
