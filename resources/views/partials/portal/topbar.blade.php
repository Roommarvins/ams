@php
    $portalDashboardActive = $portalDashboardActive ?? false;
    $portalDiscoverActive = $portalDiscoverActive ?? false;
    $portalMentorshipActive = $portalMentorshipActive ?? false;
    $portalNetworkActive = $portalNetworkActive ?? false;
    $portalDonateActive = $portalDonateActive ?? false;
    $isAlumni = auth()->user()->isAlumni();
@endphp

<header class="portal-topbar">
    <div class="portal-topbar__main">
        <div class="portal-topbar__left">
            <button
                type="button"
                class="portal-topbar__toggle d-lg-none"
                data-bs-toggle="collapse"
                data-bs-target="#portalTopbarNav"
                aria-controls="portalTopbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                @include('partials.lucide-icon', ['name' => 'menu', 'size' => 20])
            </button>
            @include('partials.htu-brand', ['class' => 'portal-topbar__brand'])
        </div>

        <form action="{{ route('portal.search') }}" method="GET" class="portal-topbar__search" role="search">
            <label class="visually-hidden" for="portalTopbarSearch">Search portal</label>
            @include('partials.lucide-icon', ['name' => 'search', 'size' => 18, 'class' => 'portal-topbar__search-icon'])
            <input
                type="search"
                name="q"
                id="portalTopbarSearch"
                class="portal-topbar__search-input"
                placeholder="Search announcements, events, jobs..."
                value="{{ request('q') }}"
                autocomplete="off"
            >
        </form>

        <div class="portal-topbar__right">
            @auth
                @include('partials.notifications-dropdown', [
                    'wrapperClass' => 'portal-topbar__notif',
                    'buttonClass' => 'portal-topbar__icon-btn dropdown-toggle',
                ])

                @php($user = auth()->user())
                @php($profileUrl = $user->profileRoute())
                <div class="dropdown portal-topbar__user">
                    <button
                        class="portal-topbar__user-toggle dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        id="portalUserMenu"
                    >
                        <span class="ams-user-avatar portal-topbar__avatar" aria-hidden="true">
                            @if($user->avatarUrl())
                                <img src="{{ $user->avatarUrl() }}" alt="" class="ams-avatar-photo ams-avatar-initials--sm" width="32" height="32">
                            @else
                                {{ $user->initials() }}
                            @endif
                        </span>
                        <span class="portal-topbar__user-name d-none d-md-inline">{{ $user->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end portal-topbar__user-menu" aria-labelledby="portalUserMenu">
                        <li class="dropdown-header">
                            <span class="d-block fw-semibold text-truncate">{{ $user->name }}</span>
                            <span class="d-block small text-muted text-truncate">{{ $user->email }}</span>
                        </li>
                        @if($profileUrl)
                            <li><a class="dropdown-item d-flex align-items-center" href="{{ $profileUrl }}">@include('partials.lucide-icon', ['name' => 'user', 'size' => 16])Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                        @endif
                        <li>
                            @include('partials.logout-form', ['asDropdownItem' => true])
                        </li>
                    </ul>
                </div>
            @endauth
        </div>
    </div>

    <div class="collapse portal-topbar__nav-collapse" id="portalTopbarNav">
        <nav class="portal-topbar__nav" aria-label="Portal navigation">
            <a
                href="{{ $isAlumni ? route('alumni.dashboard') : route('student.dashboard') }}"
                class="portal-topbar__pill{{ $portalDashboardActive ? ' portal-topbar__pill--active' : '' }}"
            >
                @include('partials.lucide-icon', ['name' => 'layout-dashboard', 'size' => 16])
                <span>Dashboard</span>
            </a>

            <div class="dropdown portal-topbar__pill-dropdown">
                <button
                    type="button"
                    class="portal-topbar__pill portal-topbar__pill--dropdown dropdown-toggle{{ $portalDiscoverActive ? ' portal-topbar__pill--active' : '' }}"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >
                    @include('partials.lucide-icon', ['name' => 'compass', 'size' => 16])
                    <span>Discover</span>
                </button>
                <ul class="dropdown-menu portal-topbar__dropdown">
                    <li>
                        <a class="dropdown-item d-flex align-items-center{{ request()->routeIs('announcements.*') ? ' active' : '' }}" href="{{ route('announcements.index') }}">
                            @include('partials.lucide-icon', ['name' => 'megaphone', 'size' => 16])
                            Announcements
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center{{ request()->routeIs('events.*') ? ' active' : '' }}" href="{{ route('events.index') }}">
                            @include('partials.lucide-icon', ['name' => 'calendar', 'size' => 16])
                            Events
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center{{ request()->routeIs('jobs.*') ? ' active' : '' }}" href="{{ route('jobs.index') }}">
                            @include('partials.lucide-icon', ['name' => 'briefcase', 'size' => 16])
                            Opportunities
                        </a>
                    </li>
                    @if($isAlumni)
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center{{ request()->routeIs('alumni.jobs.*') ? ' active' : '' }}" href="{{ route('alumni.jobs.index') }}">
                                @include('partials.lucide-icon', ['name' => 'file-text', 'size' => 16])
                                My Opportunities
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

            <div class="dropdown portal-topbar__pill-dropdown">
                <button
                    type="button"
                    class="portal-topbar__pill portal-topbar__pill--dropdown dropdown-toggle{{ $portalMentorshipActive ? ' portal-topbar__pill--active' : '' }}"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >
                    @include('partials.lucide-icon', ['name' => 'handshake', 'size' => 16])
                    <span>Mentorship</span>
                    @if(($unreadMessageCount ?? 0) > 0)
                        <span class="badge portal-badge-unread rounded-pill">{{ $unreadMessageCount }}</span>
                    @endif
                </button>
                <ul class="dropdown-menu portal-topbar__dropdown">
                    <li>
                        <a class="dropdown-item d-flex align-items-center{{ request()->routeIs($isAlumni ? 'alumni.mentorship.*' : 'student.mentorship.*') ? ' active' : '' }}" href="{{ route($isAlumni ? 'alumni.mentorship.index' : 'student.mentorship.index') }}">
                            @include('partials.lucide-icon', ['name' => 'handshake', 'size' => 16])
                            Mentorship
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center{{ request()->routeIs($isAlumni ? 'alumni.mentorship-groups.*' : 'student.mentorship-groups.*') ? ' active' : '' }}" href="{{ route($isAlumni ? 'alumni.mentorship-groups.index' : 'student.mentorship-groups.index') }}">
                            @include('partials.lucide-icon', ['name' => 'users-round', 'size' => 16])
                            Groups
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center justify-content-between{{ request()->routeIs('conversations.*') ? ' active' : '' }}" href="{{ route('conversations.index') }}">
                            <span class="d-inline-flex align-items-center">
                                @include('partials.lucide-icon', ['name' => 'message-circle', 'size' => 16])
                                Messages
                            </span>
                            @if(($unreadMessageCount ?? 0) > 0)
                                <span class="badge portal-badge-unread rounded-pill">{{ $unreadMessageCount }}</span>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>

            @if($isAlumni)
                <a
                    href="{{ route('alumni.network.index') }}"
                    class="portal-topbar__pill{{ $portalNetworkActive ? ' portal-topbar__pill--active' : '' }}"
                >
                    @include('partials.lucide-icon', ['name' => 'network', 'size' => 16])
                    <span>Network</span>
                </a>
                <a
                    href="{{ route('alumni.donations.create') }}"
                    class="portal-topbar__pill{{ $portalDonateActive ? ' portal-topbar__pill--active' : '' }}"
                >
                    @include('partials.lucide-icon', ['name' => 'heart-handshake', 'size' => 16])
                    <span>Donate</span>
                </a>
            @endif
        </nav>
    </div>
</header>
