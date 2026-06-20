@php
    $isAlumni = auth()->user()->isAlumni();

    $navLink = function (string $routePattern, string $route, string $icon, string $label, ?int $badge = null) {
        $active = request()->routeIs($routePattern);
        $class = 'admin-nav-link' . ($active ? ' admin-nav-link--active' : '');

        return compact('route', 'icon', 'label', 'class', 'badge');
    };

    $dashboardRoute = $isAlumni ? 'alumni.dashboard' : 'student.dashboard';

    $menuItems = [
        $navLink($dashboardRoute, $dashboardRoute, 'layout-dashboard', 'Dashboard'),
    ];

    $discoverItems = [
        $navLink('announcements.*', 'announcements.index', 'megaphone', 'Announcements'),
        $navLink('events.*', 'events.index', 'calendar', 'Events'),
        $navLink('jobs.*', 'jobs.index', 'briefcase', 'Opportunities'),
    ];

    if ($isAlumni) {
        $discoverItems[] = $navLink('alumni.jobs.*', 'alumni.jobs.index', 'file-text', 'My Opportunities');
    }

    $mentorshipItems = [
        $navLink(
            $isAlumni ? 'alumni.mentorship.*' : 'student.mentorship.*',
            $isAlumni ? 'alumni.mentorship.index' : 'student.mentorship.index',
            'handshake',
            'Mentorship'
        ),
        $navLink(
            'chat.*',
            'chat.index',
            'message-circle',
            'Chat',
            ($unreadMessageCount ?? 0) > 0 ? $unreadMessageCount : null
        ),
    ];

    $communityItems = $isAlumni ? [
        $navLink('alumni.network.*', 'alumni.network.index', 'network', 'Network'),
        $navLink('alumni.announcement-submissions.*', 'alumni.announcement-submissions.index', 'send', 'Submit News'),
        $navLink('alumni.donations.index', 'alumni.donations.index', 'list', 'My Donations'),
        $navLink('alumni.donations.create', 'alumni.donations.create', 'heart-handshake', 'Donate'),
    ] : [];

    $accountItems = [
        $navLink(
            $isAlumni ? 'alumni.profile.*' : 'student.profile.*',
            $isAlumni ? 'alumni.profile.edit' : 'student.profile.edit',
            'user',
            'Profile'
        ),
        $navLink('notifications.*', 'notifications.index', 'bell', 'Notifications'),
    ];
@endphp

<aside class="admin-sidebar" id="portalSidebar">
    <div class="admin-sidebar__brand">
        @include('partials.htu-brand', ['class' => 'admin-sidebar__logo'])
    </div>

    <nav class="admin-sidebar__nav" aria-label="Portal navigation">
        <ul class="admin-nav-list">
            @foreach($menuItems as $item)
                <li>
                    <a href="{{ route($item['route']) }}" class="{{ $item['class'] }}">
                        @include('partials.lucide-icon', ['name' => $item['icon'], 'size' => 18])
                        <span>{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="admin-nav-section">Explore</div>
        <ul class="admin-nav-list">
            <li class="admin-nav-group">
                <span class="admin-nav-group__label">
                    @include('partials.lucide-icon', ['name' => 'compass', 'size' => 16])
                    Discover
                </span>
                <ul class="admin-nav-sublist">
                    @foreach($discoverItems as $item)
                        <li>
                            <a href="{{ route($item['route']) }}" class="{{ $item['class'] }}">
                                @include('partials.lucide-icon', ['name' => $item['icon'], 'size' => 16])
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </li>
            <li class="admin-nav-group">
                <span class="admin-nav-group__label">
                    @include('partials.lucide-icon', ['name' => 'handshake', 'size' => 16])
                    Mentorship
                </span>
                <ul class="admin-nav-sublist">
                    @foreach($mentorshipItems as $item)
                        <li>
                            <a href="{{ route($item['route']) }}" class="{{ $item['class'] }}">
                                @include('partials.lucide-icon', ['name' => $item['icon'], 'size' => 16])
                                <span>{{ $item['label'] }}</span>
                                @if(! empty($item['badge']))
                                    <span class="badge bg-danger ms-auto">{{ $item['badge'] }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </li>
            @if($isAlumni && count($communityItems) > 0)
                <li class="admin-nav-group">
                    <span class="admin-nav-group__label">
                        @include('partials.lucide-icon', ['name' => 'users', 'size' => 16])
                        Community
                    </span>
                    <ul class="admin-nav-sublist">
                        @foreach($communityItems as $item)
                            <li>
                                <a href="{{ route($item['route']) }}" class="{{ $item['class'] }}">
                                    @include('partials.lucide-icon', ['name' => $item['icon'], 'size' => 16])
                                    <span>{{ $item['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>
            @endif
        </ul>

        <div class="admin-nav-section">Account</div>
        <ul class="admin-nav-list">
            @foreach($accountItems as $item)
                <li>
                    <a href="{{ route($item['route']) }}" class="{{ $item['class'] }}">
                        @include('partials.lucide-icon', ['name' => $item['icon'], 'size' => 18])
                        <span>{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
</aside>

<div class="admin-sidebar-backdrop" id="portalSidebarBackdrop" hidden></div>
