@extends('layouts.ams')

@section('title', 'Alumni Dashboard')

@section('content')
@php $user = auth()->user(); @endphp

@include('partials.admin.greeting', ['subtitle' => 'Welcome back to the HTU alumni community.'])

@if($stats['unread_messages'] > 0)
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
    @include('partials.admin-kpi', ['label' => 'Active Jobs', 'value' => $stats['jobs'], 'icon' => 'briefcase', 'href' => route('jobs.index')])
    @include('partials.admin-kpi', [
        'label' => 'Pending Mentorship',
        'value' => $stats['mentorship_pending'],
        'icon' => 'handshake',
        'highlight' => $stats['mentorship_pending'] > 0,
        'href' => route('alumni.mentorship.index'),
    ])
    @include('partials.admin-kpi', ['label' => 'Active Groups', 'value' => $stats['active_groups'], 'icon' => 'users-round', 'href' => route('alumni.mentorship-groups.index')])
    @include('partials.admin-kpi', [
        'label' => 'Unread Messages',
        'value' => $stats['unread_messages'],
        'icon' => 'message-circle',
        'highlight' => $stats['unread_messages'] > 0,
        'href' => route('chat.index'),
    ])
    @include('partials.admin-kpi', [
        'label' => 'My Donations',
        'value' => 'GHS ' . number_format($stats['donations_total'], 2),
        'icon' => 'heart-handshake',
        'href' => route('alumni.donations.index'),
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
                        <div class="col-12 col-sm-6">
                            @include('partials.portal-quick-link', ['href' => route('alumni.jobs.create'), 'icon' => 'plus-circle', 'label' => 'Post Opportunity'])
                        </div>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="portal-section-label">Mentorship</div>
                    <div class="row g-2 portal-quick-links">
                        <div class="col-12 col-sm-6">
                            @include('partials.portal-quick-link', [
                                'href' => route('alumni.mentorship.index'),
                                'icon' => 'handshake',
                                'label' => 'Mentorship',
                                'badge' => $stats['mentorship_pending'] > 0 ? $stats['mentorship_pending'] : null,
                            ])
                        </div>
                        <div class="col-12 col-sm-6">
                            @include('partials.portal-quick-link', [
                                'href' => route('chat.index'),
                                'icon' => 'message-circle',
                                'label' => 'Chat',
                                'badge' => $stats['unread_messages'] > 0 ? $stats['unread_messages'] : null,
                            ])
                        </div>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="portal-section-label">Community</div>
                    <div class="row g-2 portal-quick-links">
                        <div class="col-12 col-sm-6">
                            @include('partials.portal-quick-link', ['href' => route('alumni.network.index'), 'icon' => 'network', 'label' => 'Network'])
                        </div>
                        <div class="col-12 col-sm-6">
                            @include('partials.portal-quick-link', ['href' => route('alumni.announcement-submissions.index'), 'icon' => 'send', 'label' => 'Submit News'])
                        </div>
                    </div>
                </div>
                <div>
                    <div class="portal-section-label">Giving</div>
                    <div class="row g-2 portal-quick-links">
                        <div class="col-12 col-sm-6">
                            @include('partials.portal-quick-link', ['href' => route('alumni.donations.index'), 'icon' => 'heart-handshake', 'label' => 'My Donations'])
                        </div>
                        <div class="col-12 col-sm-6">
                            @include('partials.portal-quick-link', ['href' => route('alumni.donations.create'), 'icon' => 'plus-circle', 'label' => 'Donate'])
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
<div class="admin-card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h2 class="h5 mb-0 d-inline-flex align-items-center">@include('partials.lucide-icon', ['name' => 'users-round', 'size' => 18, 'class' => 'me-1'])Active Mentorship Groups</h2>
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
                    <a href="{{ route('chat.show', $group->conversation) }}" class="btn btn-sm portal-btn-outline">Open chat</a>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endif

@if($suggestions->isNotEmpty())
<div class="admin-card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h2 class="h5 mb-0 d-inline-flex align-items-center">@include('partials.lucide-icon', ['name' => 'network', 'size' => 18, 'class' => 'me-1'])People You May Know</h2>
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
