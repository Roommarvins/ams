<header class="admin-topbar">
    <div class="admin-topbar__left">
        <button type="button" class="admin-topbar__toggle btn btn-link" id="portalSidebarToggle" aria-label="Toggle sidebar" aria-controls="portalSidebar" aria-expanded="false">
            @include('partials.lucide-icon', ['name' => 'panel-left', 'size' => 20])
        </button>
        <form action="{{ route('portal.search') }}" method="GET" class="admin-topbar__search" role="search">
            <label class="visually-hidden" for="portalShellSearch">Search portal</label>
            @include('partials.lucide-icon', ['name' => 'search', 'size' => 18, 'class' => 'admin-topbar__search-icon'])
            <input
                type="search"
                name="q"
                id="portalShellSearch"
                class="admin-topbar__search-input"
                placeholder="Search announcements, events, jobs..."
                value="{{ request('q') }}"
                autocomplete="off"
            >
        </form>
    </div>

    <div class="admin-topbar__right">
        @include('partials.theme-toggle')

        @auth
            @include('partials.notifications-dropdown')
        @endauth

        @auth
            @php($user = auth()->user())
            @php($profileUrl = $user->profileRoute())
            <div class="dropdown admin-topbar__user">
                <button
                    class="admin-topbar__user-toggle dropdown-toggle"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    id="portalUserMenu"
                >
                    <span class="ams-user-avatar admin-topbar__avatar" aria-hidden="true">
                        @if($user->avatarUrl())
                            <img src="{{ $user->avatarUrl() }}" alt="" class="ams-avatar-photo ams-avatar-initials--sm" width="32" height="32">
                        @else
                            {{ $user->initials() }}
                        @endif
                    </span>
                    <span class="admin-topbar__user-name d-none d-md-inline">{{ $user->name }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end admin-topbar__user-menu" aria-labelledby="portalUserMenu">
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
</header>
