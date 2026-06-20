@php
    $navLink = function (string $routePattern, string $route, string $icon, string $label) {
        $active = request()->routeIs($routePattern);
        $class = 'admin-nav-link' . ($active ? ' admin-nav-link--active' : '');

        return compact('route', 'icon', 'label', 'class');
    };

    $menuItems = [
        $navLink('admin.dashboard', 'admin.dashboard', 'layout-dashboard', 'Dashboard'),
    ];

    $usersItems = [
        $navLink('admin.users.pending', 'admin.users.pending', 'clock', 'Pending Users'),
        $navLink('admin.users.index', 'admin.users.index', 'users', 'All Users'),
        $navLink('admin.users.create', 'admin.users.create', 'user-plus', 'Create User'),
        $navLink('admin.alumni.*', 'admin.alumni.index', 'graduation-cap', 'Alumni Directory'),
    ];

    $contentItems = [
        $navLink('admin.announcements.*', 'admin.announcements.index', 'megaphone', 'Announcements'),
        $navLink('admin.announcement-submissions.*', 'admin.announcement-submissions.index', 'inbox', 'Submission Queue'),
        $navLink('admin.events.*', 'admin.events.index', 'calendar', 'Events'),
        $navLink('admin.jobs.*', 'admin.jobs.index', 'briefcase', 'Jobs'),
    ];

    $systemItems = [
        $navLink('admin.reports.*', 'admin.reports.index', 'bar-chart-3', 'Reports'),
        $navLink('admin.audit-logs.*', 'admin.audit-logs.index', 'scroll-text', 'Audit Logs'),
        $navLink('admin.verified-graduates.*', 'admin.verified-graduates.index', 'badge-check', 'Verified Graduates'),
    ];
@endphp

<aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar__brand">
        @include('partials.htu-brand', ['class' => 'admin-sidebar__logo'])
    </div>

    <nav class="admin-sidebar__nav" aria-label="Admin navigation">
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

        <div class="admin-nav-section">Menu</div>
        <ul class="admin-nav-list">
            <li class="admin-nav-group">
                <span class="admin-nav-group__label">
                    @include('partials.lucide-icon', ['name' => 'users', 'size' => 16])
                    Users
                </span>
                <ul class="admin-nav-sublist">
                    @foreach($usersItems as $item)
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
                    @include('partials.lucide-icon', ['name' => 'folder-open', 'size' => 16])
                    Content
                </span>
                <ul class="admin-nav-sublist">
                    @foreach($contentItems as $item)
                        <li>
                            <a href="{{ route($item['route']) }}" class="{{ $item['class'] }}">
                                @include('partials.lucide-icon', ['name' => $item['icon'], 'size' => 16])
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </li>
            <li>
                <a href="{{ route('admin.mentorship.index') }}" class="admin-nav-link{{ request()->routeIs('admin.mentorship.*') ? ' admin-nav-link--active' : '' }}">
                    @include('partials.lucide-icon', ['name' => 'handshake', 'size' => 18])
                    <span>Mentorship</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.mentorship-groups.index') }}" class="admin-nav-link{{ request()->routeIs('admin.mentorship-groups.*') ? ' admin-nav-link--active' : '' }}">
                    @include('partials.lucide-icon', ['name' => 'users-round', 'size' => 18])
                    <span>Groups</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.donations.index') }}" class="admin-nav-link{{ request()->routeIs('admin.donations.*') ? ' admin-nav-link--active' : '' }}">
                    @include('partials.lucide-icon', ['name' => 'banknote', 'size' => 18])
                    <span>Donations</span>
                </a>
            </li>
        </ul>

        <div class="admin-nav-section">System</div>
        <ul class="admin-nav-list">
            @foreach($systemItems as $item)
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

<div class="admin-sidebar-backdrop" id="adminSidebarBackdrop" hidden></div>
